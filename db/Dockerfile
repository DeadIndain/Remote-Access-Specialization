FROM debian:bookworm-slim

ENV DEBIAN_FRONTEND=noninteractive
ENV PYTHONUNBUFFERED=1

RUN apt-get update \
    && apt-get install -y --no-install-recommends openssh-server python3 python3-flask passwd curl iproute2 iputils-ping procps net-tools \
    && rm -rf /var/lib/apt/lists/* \
    && mkdir -p /var/run/sshd /opt/dbapp \
    && useradd -m -s /bin/bash dba \
    && echo 'dba:password123' | chpasswd

COPY app.py /opt/dbapp/app.py
COPY sshd_config /etc/ssh/sshd_config
COPY entrypoint.sh /entrypoint.sh

RUN chmod 755 /entrypoint.sh

EXPOSE 22 5000

ENTRYPOINT ["/entrypoint.sh"]