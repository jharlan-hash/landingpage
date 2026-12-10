# landingpage
landing page for jacksovern.xyz

## Deploy with Dokploy

This repository builds the Hugo site into an Apache/PHP image. The PHP endpoint
checks only the service hosts listed in `config.yml`.

1. Ensure Dokploy checks out the `themes/terminalcv` Git submodule.
2. Set `TS_AUTHKEY` as a secret environment variable for the Compose deployment.
   The Tailscale node needs permission to reach the configured service hosts.
3. Ensure the Dokploy proxy network exists (defaults to `dokploy-network`).
   Set `DOKPLOY_NETWORK_NAME` if Dokploy uses a different network name.
4. Configure the public domain in Dokploy to route to the `tailscale` service
   on port `80`.

The web container shares the Tailscale sidecar's network namespace so PHP can
resolve tailnet DNS and check internal services. The public homepage still
routes through Dokploy's proxy. Do not commit the Tailscale auth key.

To build the image locally, run `docker compose build`. Running the full stack
also requires a valid `TS_AUTHKEY`, `/dev/net/tun`, and the Dokploy proxy
network.
