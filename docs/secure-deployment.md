# Secure plugin deployment

GitHub Actions uses explicit FTPS on port 21 at `sv51.byethost51.org`
and verifies the server certificate. Only pushes to `main` and authorized
manual runs from `main` can deploy. Pull request validation runs without
deployment credentials.

The iFastNet server hostname was verified on December 9, 2026. The shared
account authenticated over TLS 1.3, and encrypted upload, download,
SHA-256 integrity, and selective deletion passed in a temporary directory
outside `public_html`. The directory was removed after the test.

Keep the existing plugin destination, exclusions, and
`.ftp-deploy-sync-state.json` file. Back up the state file before the first
approved deployment and review the planned changes with a dry run if needed.
The isolated test left the production state file untouched.

Check `FTP_USERNAME` and `FTP_PASSWORD` against the verified account. The
workflow now uses the certificate-matching hostname directly, so
`FTP_SERVER` is unused. Coordinate any credential rotation with RM Portfolio
and the existing local transfer profiles, since those connections previously
used plain FTP.
[Coordinated deployment notes](https://github.com/lancemonotone/rm-portfolio/blob/main/docs/secure-deployment.md)
