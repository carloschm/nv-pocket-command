# NV Pocket Command (PWA · Tech-Noir HUD)

Mobile-first **Progressive Web App (PWA)** built for rapid agency operations, parallel uptime telemetry, and standardized 3-tier e-commerce quoting.

## Features
- **Zero-Framework Frontend**: Pure HTML5, CSS3, and Vanilla JS (`< 20 KB` total) with a 90s Tech-Noir HUD aesthetic and offline Service Worker (`sw.js`).
- **Parallel Uptime Telemetry (`curl_multi`)**: Concurrent PHP endpoint checking HTTP status codes and response latency (`ms`) across production deployments.
- **Standardized 3-Tier Quoting**: Instant WhatsApp proposal & delivery-act generator aligned with tiered architecture (`Start`, `Pro + IA`, `Flagship`).
- **PIN Access Gate**: Clean token/PIN authentication backed by external `config.php` (never committed).

## Quick Setup
1. Copy `config.example.php` to `config.php` and configure your team PINs and monitored URLs.
2. Deploy to any PHP 8+ HTTPS host.
3. Open on mobile Chrome/Safari and tap **Install App** (`manifest.webmanifest` + `sw.js`).

## Author
**Carlos Chirinos** — Full-Stack Developer & AI Automation Consultant ([Negocio Visible](https://negociovisible.online/))
