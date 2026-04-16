#!/bin/bash
set -e

mkdir -p /var/run/sshd
ssh-keygen -A
/usr/sbin/sshd
exec apache2-foreground