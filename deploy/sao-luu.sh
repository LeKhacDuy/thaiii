#!/bin/bash
# Sao luu hang dem ca hai site. Giu 7 ban gan nhat.
set -u
D=/root/backups
NGAY=$(date +%Y%m%d-%H%M)

# --- BB Shop: database + wp-content ---
mysqldump --single-transaction --quick --default-character-set=utf8mb4 bbshop \
  | gzip > "$D/bbshop-db-$NGAY.sql.gz"
tar czf "$D/bbshop-content-$NGAY.tar.gz" -C /var/www/hangthaigiare wp-content 2>/dev/null

# --- vngrouptourist: ma nguon (khong gom node_modules va .next vi build lai duoc) ---
tar czf "$D/vngt-$NGAY.tar.gz" \
  --exclude='node_modules' --exclude='.next' --exclude='.git' \
  -C /code vngt-new 2>/dev/null

# --- Cau hinh he thong ---
tar czf "$D/cauhinh-$NGAY.tar.gz" /etc/nginx /etc/php/8.3/fpm/pool.d \
  /etc/mysql/mariadb.conf.d /root/.pm2/dump.pm2 2>/dev/null

# Xoa ban cu, moi loai giu 7
for loai in bbshop-db bbshop-content vngt cauhinh; do
  ls -1t "$D/$loai-"* 2>/dev/null | tail -n +8 | xargs -r rm -f
done

echo "$(date '+%F %T') xong - $(du -sh $D | cut -f1)" >> /var/log/sao-luu.log
