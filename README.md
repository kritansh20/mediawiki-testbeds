# MediaWiki testbeds

Four MediaWiki 1.47.0-alpha wikis for Test Companion build-run testing, built from one Dockerfile. Each image carries its own SQLite database snapshot, so every restart starts from the same clean state (Admin / `dockerpass`, the `TestCampaign` CentralNotice campaign active).

| `VARIANT` | Test repo | What is planted in the wiki |
| --- | --- | --- |
| `clean` | mediawiki-testing-2 (test bugs live in the test repo) | nothing |
| `bugged` | mediawiki-testing-1 | 5 product bugs (`patches/product-bugs.patch`) |
| `envfail` | mediawiki-testing-3 | uploads read-only, `max_input_vars = 30` |
| `combined` | mediawiki-testing-4 | the 5 product bugs and both environment faults |

## Run locally

```sh
docker build --build-arg VARIANT=combined -t mw-combined .
docker run --rm -p 8090:80 mw-combined
```

Then run a test repo with `MW_SERVER=http://localhost:8090 MW_SCRIPT_PATH=/w MEDIAWIKI_USER=Admin MEDIAWIKI_PASSWORD=dockerpass`.

## Render

Each variant is a Render Docker web service built from this repo with the environment variable `VARIANT` (Render passes it to the build) and a generated `MW_SECRET_KEY`. `$wgServer` comes from `MW_SERVER`, else Render's `RENDER_EXTERNAL_URL`.

On the free plan a service sleeps after 15 minutes idle; the first request after that takes about a minute. Open the wiki once before a test run.
