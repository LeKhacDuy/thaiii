#!/usr/bin/env bash
# Chep cau hinh nginx trong kho nay len VPS, kiem tra cu phap roi nap lai.
# Neu nginx bao loi thi tu tra lai ban cu, web dang chay khong bi anh huong.
#
#   VPS=root@<ip-vps> bash deploy/ap-dung-nginx.sh
#
# IP khong ghi trong kho - xem bang dieu khien Vinahost.
set -euo pipefail
: "${VPS:?Dat bien VPS truoc, vi du: VPS=root@1.2.3.4 bash deploy/ap-dung-nginx.sh}"
cd "$(dirname "$0")/nginx"

scp -q hangthaigiare.conf "$VPS:/tmp/hangthaigiare.moi"
scp -q oneshield-log.conf "$VPS:/tmp/oneshield-log.moi"

ssh "$VPS" 'set -e
STAMP=$(date +%Y%m%d-%H%M%S)
SITE=/etc/nginx/sites-available/hangthaigiare
LOG=/etc/nginx/conf.d/oneshield-log.conf

cp -a "$SITE" "/root/hangthaigiare.nginx.$STAMP"
if [ -f "$LOG" ]; then cp -a "$LOG" "/root/oneshield-log.conf.$STAMP"; fi

install -m 644 /tmp/oneshield-log.moi "$LOG"
install -m 644 /tmp/hangthaigiare.moi "$SITE"
rm -f /tmp/hangthaigiare.moi /tmp/oneshield-log.moi

if nginx -t; then
    systemctl reload nginx
    echo "Da ap dung. Ban cu luu o /root/hangthaigiare.nginx.$STAMP"
else
    echo "Cau hinh moi bi loi, dang tra lai ban cu..."
    cp -a "/root/hangthaigiare.nginx.$STAMP" "$SITE"
    if [ -f "/root/oneshield-log.conf.$STAMP" ]; then
        cp -a "/root/oneshield-log.conf.$STAMP" "$LOG"
    else
        rm -f "$LOG"
    fi
    nginx -t && systemctl reload nginx
    exit 1
fi'
