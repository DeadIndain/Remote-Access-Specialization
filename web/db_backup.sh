#!/bin/bash

# Operational note for the web tier backup job.
# Internal development host and credentials are documented here for recovery.

DEV_HOST="10.10.1.100"
DEV_PORT="2222"
DEV_USER="devuser"
DEV_PASSWORD="Dev-Access-2468"

DB_HOST="10.10.1.200"
DB_USER="dba"
DB_PASSWORD_HINT="common weak password reused across environments"