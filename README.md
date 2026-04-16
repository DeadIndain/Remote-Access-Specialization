# Remote Access Specialization Lab

This workspace now contains a self-contained Docker lab that models the three-tier network from the spec.

## What is included

- A public web tier with the vulnerable `status.php` command injection page.
- An internal development host with SSH on port `2222` and TCP forwarding enabled.
- An internal DB host with an SSH service and a localhost-only Flask admin panel on `127.0.0.1:5000`.
- Fixed IP addressing that matches the spec as closely as possible inside Docker.

## Start the lab

```bash
docker compose up --build
```

## Default layout

- Web server: `192.168.10.50` on the front network and `10.10.1.50` on the internal network.
- Dev server: `10.10.1.100`.
- DB server: `10.10.1.200`.

If you want to test from the Docker host directly, the web application is also published on `http://localhost:8080`.

## Files

- `docker-compose.yml` defines the network topology and service wiring.
- `web/` contains the PHP app, SSH config, and the credential hint script.
- `dev/` contains the pivot host image and SSH configuration.
- `db/` contains the internal database host and its local Flask admin panel.
