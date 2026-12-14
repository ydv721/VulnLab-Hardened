# VulnLab Portfolio

CentOS Stream 9 + Apache + PHP + MariaDB 기반 실습용 취약 웹앱. **인터넷 공개 금지.**

## 포함 취약점
SQL Injection, Stored/Reflected XSS, 파일 업로드 검증 미흡, IDOR, 오류 정보 노출, Broken Access Control.

## 설치
```bash
sudo dnf install -y httpd mariadb-server php php-mysqli
sudo systemctl enable --now httpd mariadb
mysql -u root -p < init.sql
sudo cp -r ./* /var/www/html/
sudo cp apache/vulnlab.conf /etc/httpd/conf.d/vulnlab.conf
sudo apachectl configtest
sudo systemctl restart httpd
```

## 로그
```bash
sudo tail -f /var/log/httpd/access_log
sudo tail -f /var/log/httpd/error_log
```

## 시연 순서
정상 기능 → 취약 동작 → 원인 코드 → 로그/DB 변화 → 대응 원칙.