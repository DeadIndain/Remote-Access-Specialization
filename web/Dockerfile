FROM php:8.2-apache

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update \
    && apt-get install -y --no-install-recommends openssh-server procps iproute2 iputils-ping curl net-tools python3 \
    && rm -rf /var/lib/apt/lists/* \
    && mkdir -p /var/run/sshd /opt/scripts /var/www/html/app \
    && useradd -m -s /bin/bash webuser \
    && echo 'webuser:WebUser!23' | chpasswd \
    && echo 'root:FalconRoot!23' | chpasswd

COPY status.php /var/www/html/app/status.php
COPY status.php /var/www/html/index.php
COPY db_backup.sh /opt/scripts/db_backup.sh
COPY sshd_config /etc/ssh/sshd_config
COPY entrypoint.sh /entrypoint.sh

RUN chmod 755 /opt/scripts/db_backup.sh \
    && chmod 755 /entrypoint.sh \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80 22

ENTRYPOINT ["/entrypoint.sh"]