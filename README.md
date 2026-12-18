# TP Laboratory Research Group

*Official Website of TP Laboratory Research Group — Universitas Gadjah Mada*

A web-based platform developed to introduce the TP Laboratory Research Group, showcase its research activities, publications, news, and achievements, and provide content management capabilities for administrators.

---

## About the Project

TP Laboratory Research Group is a research group website developed as part of *Proyek Aplikasi Dasar 1 (PAD1)* at Universitas Gadjah Mada.

The platform serves as an information hub for visitors to explore the laboratory's research activities, academic publications, latest news, and achievements. It also provides administrative capabilities to manage website content.

## Features

### Public Website

- **Home Page** — Introduces the research group and highlights important information.
- **Research Catalog** — Displays research projects and their details.
- **Publications** — Presents academic publications and related information.
- **News & Issues** — Shares the latest laboratory news and updates.
- **Achievements** — Showcases research accomplishments and recognitions.
- **Responsive Interface** — Provides an accessible experience across different screen sizes.

### Content Management

- **Administrator Authentication** — Provides authenticated access to administrative functionality.
- **Inline Administrator Mode** — Allows administrators to manage selected website content directly through the website interface.
- **Global Site Settings** — Supports management of shared website content and configuration.
- **Content Management** — Supports managing research projects, publications, news, and achievements.
- **Media Management** — Supports uploading and managing website images.

## Technology Stack

The project uses the following technologies:

| Technology | Purpose |
|---|---|
| PHP | Backend programming language |
| Laravel 13 | Web application framework |
| Blade | Server-side templating |
| JavaScript | Client-side interactions |
| CSS | Website styling |
| Vite | Frontend asset bundling |
| SQLite / MySQL | Database options, depending on environment |

The final technology list and versions should be verified against the actual project configuration.

## Project Structure

```text
Website-TP-Laboratory-Research-Group/
├── app/
│   ├── Http/
│   ├── Models/
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   └── images/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── docs/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

This structure is an overview. Refer to the repository for the complete implementation.

## Installation and Setup

### Prerequisites

Make sure the following tools are installed:

- PHP 8.3 or later
- Composer
- Node.js and npm
- A supported database engine
- Git

### 1. Clone the Repository

```bash
git clone [https://github.com/aryaramadhi/Website-TP-Laboratory-Research-Group.git](https://github.com/aryaramadhi/Website-TP-Laboratory-Research-Group.git)
cd Website-TP-Laboratory-Research-Group
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Configure Environment

```bash
cp .env.example .env
```

Configure the database connection and other required environment variables in the `.env` file.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Database Migrations

```bash
php artisan migrate
```

If seed data is required, consult the development setup instructions before running seeders.

### 6. Build Frontend Assets

For development:

```bash
npm run dev
```

For production:

```bash
npm run build
```

### 7. Start the Development Server

```bash
php artisan serve
```

Open the application at:

```text
[http://127.0.0.1:8000](http://127.0.0.1:8000)
```

## Environment Configuration

The application uses environment variables defined in `.env`.

Important configuration includes:

- Application name and environment
- Application URL
- Database connection
- Session configuration
- Cache configuration
- File storage configuration

Never commit `.env` or expose sensitive credentials in the repository.

## Screenshots

The following screenshots showcase the deployed public-facing TP Laboratory Research Group website ([tp-lab.wasmer.app](https://tp-lab.wasmer.app/)). Capture details and route references are documented in [docs/screenshots/README.md](docs/screenshots/README.md).

### Home Page

The main landing page introducing the TP Laboratory Research Group, showing the public navigation bar and five-slide hero carousel.

![Home Page](docs/screenshots/home.png)

### Research Catalog

A catalog of research projects available to visitors (`/riset`), displaying the page hero banner and project cards with status badges, thumbnails, excerpts, and detail links.

![Research Catalog](docs/screenshots/research-catalog.png)

### Research Detail

Detailed information about an individual research project (`/riset/20`), presenting featured imagery, project title, date, researcher and supervisor attribution, project description, and supporting gallery photos.

![Research Detail](docs/screenshots/research-detail.png)

### Publications

A collection of academic publications (`/publikasi`) organized in year-grouped accordions (`2024` and `2021`) with citation details and DOI links.

![Publications](docs/screenshots/publications.png)

### News & Issues

Laboratory news and updates (`/berita`), showing the page hero banner and article cards with imagery, excerpts, and links to full articles.

![News & Issues](docs/screenshots/news.png)

### Achievements

Research achievements and recognitions (`/prestasi`), displaying the page hero banner and award cards with event photos, year badges (`2025` and `2024`), titles, and summaries.

![Achievements](docs/screenshots/achievements.png)

## Documentation

Additional project documentation will be maintained in the `docs/` directory.

Planned documentation includes:

- Technical documentation
- Application architecture
- Database structure and relationships
- Installation and development guide
- Screenshots and interface documentation

## Development Workflow

The project uses Git for version control.

Contributors are encouraged to:

1. Create a dedicated branch for each feature or bug fix.
2. Follow consistent commit message conventions.
3. Test changes before submitting them.
4. Submit changes through Pull Requests for review.
5. Avoid committing environment files, credentials, dependencies, or generated files.

## Contributors

This project is developed collaboratively as part of Proyek Aplikasi Dasar 1 (PAD1), Universitas Gadjah Mada.

| Contributor | Responsibility |
|---|---|
| Arya Ramadhi | Project Manager |
| Atthariq Bagus Fadillah | UI/UX Designer |
| Haydar Istma Ulhaq | Frontend Developer |
| Anindya Pandu Kinasih | Backend / API Developer & Testing |

Responsibilities should be updated if the team's final role assignments change.

## Project Status

The project is under development. Features, documentation, and deployment information may be updated as development progresses.

## License

No license has been specified yet. Usage, modification, and redistribution terms should be determined by the project owner.
