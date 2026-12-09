## Agent skills

### Deploy / production files

Plugin files deploy to rusmiller.com via GitHub Actions on push to `main` (`.github/workflows/deploy.yml`). Do not FTP or curl-upload this plugin. After a merged task, check out `main` and pull so local matches GitHub.
