#!/usr/bin/env bash
# Banco PRÓPRIO dos coletores antigos (dono, 01/12/2026): a HostGator foi cancelada e o domínio sistemasrjd.com.br passa a apontar para a
# VPS (82.25.76.130; DNS trocado pelo dono no registro.br). Os coletores antigos instalados nos clientes ligam DIRETO no MySQL desse domínio
# (porta 3306, usuário sistem84, banco sistem84_impressoras) e só fazem UPDATE na tabela `contador` (por cliente, ou por ip + cliente).
#
# Para não abrir o MySQL principal da GR (gr_mysql tem root@'%' e o PDV inteiro), este script sobe um MySQL SEPARADO e pequeno:
#   - contêiner gr_contador_mysql (mysql:8.0), porta 3306 pública, volume gr_contador_mysql_data, rede zap-agenda_zap_net;
#     enxuto: sem binlog (o do gr_mysql já encheu 28 GB) e redo de 16 MB; ~150 MB de disco e até 400 MB de memória;
#   - root só em localhost (senha aleatória gerada na VPS, em /root/.config/gr-contador-mysql.env, nunca impressa);
#   - banco sistem84_impressoras com a tabela `contador` copiada do gr_mysql (os UPDATEs precisam achar as linhas);
#   - usuário 'sistem84'@'%' (mysql_native_password, como na HostGator; a senha é a mesma gravada nos coletores e já está em
#     /root/.config/gr-contador-sync.env como SOURCE_DB_PASSWORD) só com SELECT, INSERT, UPDATE nessa tabela;
#   - usuário 'gr_sync'@'172.18.%' (só de dentro da VPS, só leitura + PROCESS que o mysqldump do MySQL 8 pede) para a rotina de cópia.
# E aponta a rotina já existente (ops/sync-contador.sh, a cada 10 min) para ler daqui em vez da HostGator: ela só importa linhas novas ou
# mais recentes, então não sobrescreve o que os coletores novos gravam pela API.
#
# Uso (na VPS, como root):  bash contador-mysql.sh --dry-run | --apply | --desfazer
set -Eeuo pipefail

MODE="${1:---dry-run}"
NAME=gr_contador_mysql
VOLUME=gr_contador_mysql_data
NETWORK=zap-agenda_zap_net
IMAGE=mysql:8.0
DB=sistem84_impressoras
SYNC_ENV=/root/.config/gr-contador-sync.env
OWN_ENV=/root/.config/gr-contador-mysql.env
STAMP="$(date -u +%Y%m%dT%H%M%SZ)"

die() { echo "ERRO: $*" >&2; exit 1; }
say() { echo "== $*"; }

[[ $EUID -eq 0 ]] || die "rode como root na VPS"
[[ -r "$SYNC_ENV" ]] || die "não achei $SYNC_ENV (a senha do usuário dos coletores vem dele)"
docker inspect gr_mysql >/dev/null 2>&1 || die "gr_mysql não está de pé"

src_get() { grep -E "^$1=" "$SYNC_ENV" | head -1 | cut -d= -f2-; }
COLETOR_USER="$(src_get SOURCE_DB_USER)"
COLETOR_PASS="$(src_get SOURCE_DB_PASSWORD)"
[[ -n "$COLETOR_USER" && -n "$COLETOR_PASS" ]] || die "SOURCE_DB_USER/SOURCE_DB_PASSWORD vazios em $SYNC_ENV"
[[ "$COLETOR_USER" =~ ^[A-Za-z0-9_]+$ ]] || die "usuário dos coletores com caracteres inesperados"

case "$MODE" in
  --desfazer)
    say "Desfazendo"
    docker rm -f "$NAME" >/dev/null 2>&1 && echo "contêiner $NAME removido" || echo "contêiner $NAME não existia"
    last="$(ls -1t "$SYNC_ENV".bak-* 2>/dev/null | head -1 || true)"
    if [[ -n "$last" ]]; then cp -p "$last" "$SYNC_ENV" && echo "rotina de cópia voltou ao arquivo $last"; fi
    echo "O volume $VOLUME foi MANTIDO (dados). Para apagar de vez: docker volume rm $VOLUME"
    exit 0 ;;
  --dry-run|--apply|--continuar) ;;
  *) die "uso: $0 --dry-run | --apply | --continuar | --desfazer" ;;
esac

say "Conferências (só leitura)"
if [[ "$MODE" != "--continuar" ]] && ss -tlnH | grep -qE ':3306\b'; then die "a porta 3306 já está em uso na VPS"; fi
if [[ "$MODE" != "--continuar" ]]; then docker inspect "$NAME" >/dev/null 2>&1 && die "o contêiner $NAME já existe (use --continuar para só os passos 4 a 6, ou --desfazer)"; fi
docker network inspect "$NETWORK" >/dev/null || die "rede $NETWORK não existe"
ROWS="$(docker exec gr_mysql sh -lc 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot -N -e "select count(*) from sistem84_impressoras.contador"')"
echo "linhas na tabela contador do gr_mysql: $ROWS"
echo "usuário dos coletores: ${COLETOR_USER:0:3}*** (senha vem de $SYNC_ENV, não é impressa)"
echo "DNS de sistemasrjd.com.br agora: $(getent hosts sistemasrjd.com.br | awk '{print $1}' || true) (esperado 82.25.76.130 depois da troca no registro.br)"

if [[ "$MODE" == "--dry-run" ]]; then
  cat <<EOF
Plano (nada foi feito):
  1. gerar senha de root aleatória em $OWN_ENV (permissão 600)
  2. docker run $NAME ($IMAGE, porta 3306 pública, volume $VOLUME, rede $NETWORK, root só em localhost, ~400 MB de memória)
  3. copiar a tabela contador ($ROWS linhas) do gr_mysql para o banco $DB do $NAME
  4. criar '${COLETOR_USER:0:3}***'@'%' (mysql_native_password) com SELECT, INSERT, UPDATE só em $DB.contador,
     e 'gr_sync'@'172.18.%' (só leitura, só de dentro da VPS) para a rotina de cópia
  5. cópia de $SYNC_ENV para $SYNC_ENV.bak-$STAMP; SOURCE_DB_HOST=$NAME e usuário gr_sync (a rotina de 10 min passa a ler daqui)
  6. testes: o usuário dos coletores entra pelo IP público e faz um UPDATE sem efeito; root pelo IP público é recusado
Para desfazer: $0 --desfazer
EOF
  exit 0
fi

own_mysql() { docker exec -i "$NAME" sh -lc 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot "$@"' sh "$@"; }
if [[ "$MODE" == "--apply" ]]; then
say "1. Senha de root (gerada aqui, não impressa)"
umask 077
if [[ ! -s "$OWN_ENV" ]]; then
  printf 'MYSQL_ROOT_PASSWORD=%s\n' "$(head -c 48 /dev/urandom | base64 | tr -dc 'A-Za-z0-9' | head -c 32)" > "$OWN_ENV"
fi
chmod 600 "$OWN_ENV"

say "2. Subindo $NAME"
docker run -d --name "$NAME" --restart unless-stopped \
  --network "$NETWORK" -p 3306:3306 \
  -v "$VOLUME":/var/lib/mysql \
  --env-file "$OWN_ENV" -e MYSQL_ROOT_HOST=localhost \
  --memory 400m \
  "$IMAGE" \
  --skip-name-resolve --performance-schema=OFF --innodb-buffer-pool-size=32M --max-connections=60 \
  --skip-log-bin --innodb-redo-log-capacity=16777216 \
  --character-set-server=latin1 --collation-server=latin1_swedish_ci >/dev/null
for i in $(seq 1 60); do
  if docker exec "$NAME" sh -lc 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot -h127.0.0.1 --protocol=TCP -N -e "select 1"' </dev/null >/dev/null 2>&1; then break; fi
  sleep 2
  [[ $i -eq 60 ]] && die "o $NAME não ficou pronto em 2 min (veja: docker logs $NAME)"
done
echo "pronto"

say "3. Copiando a tabela contador"
docker exec gr_mysql sh -lc 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysqldump -uroot --single-transaction --no-tablespaces --skip-triggers --set-gtid-purged=OFF sistem84_impressoras contador' > "/tmp/contador-$STAMP.sql"
printf 'CREATE DATABASE IF NOT EXISTS `%s` DEFAULT CHARACTER SET latin1;\n' "$DB" | own_mysql
own_mysql "$DB" < "/tmp/contador-$STAMP.sql"
rm -f "/tmp/contador-$STAMP.sql"
echo "linhas copiadas: $(own_mysql -N -e "select count(*) from $DB.contador" </dev/null)"
fi
[[ "$MODE" == "--continuar" ]] && echo "linhas no $NAME: $(own_mysql -N -e "select count(*) from $DB.contador" </dev/null)"

say "4. Usuários: o dos coletores (público, só esta tabela) e o da rotina de cópia (só de dentro da VPS, só leitura)"
SYNC_PASS="$(grep -E '^SYNC_READ_PASSWORD=' "$OWN_ENV" | cut -d= -f2- || true)"
if [[ -z "$SYNC_PASS" ]]; then
  SYNC_PASS="$(head -c 48 /dev/urandom | base64 | tr -dc 'A-Za-z0-9' | head -c 32)"
  printf 'SYNC_READ_PASSWORD=%s\n' "$SYNC_PASS" >> "$OWN_ENV"
fi
export COLETOR_USER COLETOR_PASS SYNC_PASS
# As senhas entram no contêiner por variável de ambiente (sem valor na linha de comando) e viram texto SQL lá dentro.
docker exec -i -e COLETOR_USER -e COLETOR_PASS -e SYNC_PASS "$NAME" sh -s <<'SH'
q() { printf '%s' "$1" | sed -e 's/\\/\\\\/g' -e "s/'/\\\\'/g"; }
MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot <<SQL
CREATE USER IF NOT EXISTS '$COLETOR_USER'@'%' IDENTIFIED WITH mysql_native_password BY '$(q "$COLETOR_PASS")';
GRANT SELECT, INSERT, UPDATE ON sistem84_impressoras.contador TO '$COLETOR_USER'@'%';
CREATE USER IF NOT EXISTS 'gr_sync'@'172.18.%' IDENTIFIED WITH mysql_native_password BY '$(q "$SYNC_PASS")';
GRANT SELECT ON sistem84_impressoras.contador TO 'gr_sync'@'172.18.%';
GRANT PROCESS ON *.* TO 'gr_sync'@'172.18.%';
FLUSH PRIVILEGES;
SQL
SH
echo "usuários criados: coletores (SELECT, INSERT, UPDATE em $DB.contador, de qualquer lugar) e gr_sync (só leitura, só da rede interna)"

say "5. Rotina de cópia passa a ler o $NAME"
cp -p "$SYNC_ENV" "$SYNC_ENV.bak-$STAMP"
sed -i -E "s/^SOURCE_DB_HOST=.*/SOURCE_DB_HOST=$NAME/; s/^SOURCE_DB_USER=.*/SOURCE_DB_USER=gr_sync/" "$SYNC_ENV"
grep -v '^SOURCE_DB_PASSWORD=' "$SYNC_ENV" > "$SYNC_ENV.tmp" && printf 'SOURCE_DB_PASSWORD=%s\n' "$SYNC_PASS" >> "$SYNC_ENV.tmp" && mv "$SYNC_ENV.tmp" "$SYNC_ENV" && chmod 600 "$SYNC_ENV"
echo "SOURCE_DB_HOST=$NAME, usuário gr_sync (cópia anterior: $SYNC_ENV.bak-$STAMP)"

say "6. Testes pelo IP público"
PUB=82.25.76.130
if docker run --rm -e MYSQL_PWD="$COLETOR_PASS" --network host "$IMAGE" mysql -h"$PUB" -P3306 -u"$COLETOR_USER" "$DB" -N \
     -e "select count(*) from contador; update contador set data=data where id=-1;" >/dev/null 2>&1; then
  echo "OK: o usuário dos coletores entra pelo IP público, lê e atualiza"
else
  echo "FALHOU: o usuário dos coletores não entrou pelo IP público (veja docker logs $NAME)"; exit 1
fi
if docker run --rm -e MYSQL_PWD=x --network host "$IMAGE" mysql -h"$PUB" -P3306 -uroot -e "select 1" >/dev/null 2>&1; then
  echo "ATENÇÃO: root entrou pelo IP público (não deveria)"; exit 1
else
  echo "OK: root pelo IP público é recusado"
fi
echo "Rode a rotina uma vez para conferir:  /root/gr-cartuchos-site/ops/sync-contador.sh  (e veja /var/log/gr-contador-sync.log)"
say "FEITO"
