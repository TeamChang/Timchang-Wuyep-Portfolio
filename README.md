# Timchang Wuyep — Portfolio

My personal portfolio site, showcasing my work as a Software & Mobile Engineer: shipped web, iOS, and Android products across SaaS, fintech, and AI.

🔗 Live site: https://timchang-wuyep.nandatech.com.ng

## About

I'm a Software Engineer with 5+ years of experience building production web, mobile (iOS & Android), and AI-powered SaaS platforms — full-stack across Next.js, Node.js, Swift, Kotlin, and TypeScript. This site is a static landing page with sections for my background, skills, and featured projects (MessyChat, All Things IMG, Invoice Receipt Generator, BulkCut Lens, Puzzle & Play, Private Eyes), plus a working contact form.

## Tech Stack

- **Markup/Styles:** HTML5, Sass/CSS3, Bootstrap
- **Scripts:** jQuery, Owl Carousel, Headroom.js
- **Contact form:** PHP (PEAR `Mail`/`Mail_Mime`) via `send_email.php`

## Project Structure

```
.
├── index.html              # Main page
├── css/                    # Compiled stylesheets & vendor CSS
├── sass/                   # Sass source
├── js/                     # Vendor & custom scripts
├── images/                 # Site images
├── font/                   # Icon/webfonts
├── send_email.php          # Contact form handler (PEAR Mail SMTP)
├── email-config.sample.php # Template for SMTP credentials
├── site.webmanifest
├── robots.txt / sitemap.xml / llms.txt
```

## Running Locally

This is a static site — no build step required.

```bash
# from the project root
python3 -m http.server 8000
```

Then open http://localhost:8000.

### Contact form

The contact form (`send_email.php`) needs SMTP credentials to send mail and requires a PHP environment (e.g. `php -S localhost:8000`) plus the PEAR `Mail` and `Mail_Mime` packages.

1. Copy `email-config.sample.php` to `email-config.php`.
2. Fill in your real SMTP username/password in `email-config.php`.

`email-config.php` is gitignored and never committed — keep real credentials out of version control.

## Deployment

The live site is hosted on shared hosting (cPanel). Deploy by syncing this repo's files to the web root, and make sure `email-config.php` exists on the server (it's not part of the repo).

## Contact

- Email: captaintimchang@gmail.com
- LinkedIn: https://linkedin.com/in/timchang-wuyep
- Twitter/X: https://twitter.com/timxhang
- Instagram: https://www.instagram.com/tim.xhang

---

© Timchang Wuyep. All rights reserved.
