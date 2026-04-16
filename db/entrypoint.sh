#!/bin/bash
set -e

mkdir -p /var/run/sshd
ssh-keygen -A
python3 /opt/dbapp/app.py &
exec /usr/sbin/sshd -D -e