# Random-ass-projects

## Introduction

Random-ass-projects is a collection of experimental and AI-powered projects.
The projects here may be incomplete, change frequently, or behave unexpectedly.
They are meant for learning and experimentation rather than production use.

This repository will grow as new ideas are built. Each project should live in its
own directory with its own setup instructions and documentation.

## Projects

| Project | Description | Status |
| --- | --- | --- |
| [Homepage](./public/) | A PHP landing page that showcases the projects in this repo | In progress |

<!--
  To add a project, copy the row below, fill it in, and remove the comment markers.

| Project | Description | Status |
| --- | --- | --- |
| [project-name](./project-name/) | A short description of what it does | In progress |
-->

## Repository Structure

```text
.
├── public/                  # Public web root and homepage
│   ├── index.php            # Homepage; edit $projects to add a project card
│   ├── style.css            # Site styles
│   └── assets/css/style.css # Copy of the stylesheet
├── app/                     # Application code (currently empty)
├── config/                  # Configuration (currently empty)
└── routes/                  # Route definitions (currently empty)
```

## Running the Homepage Locally

The homepage is a single PHP file with no dependencies.

```bash
php -S localhost:8000 -t public
```

Then open <http://localhost:8000> in your browser.

### Adding a Project to the Homepage

Edit the `$projects` array at the top of `public/index.php`:

```php
$projects = [
    [
        'name' => 'My Project',
        'description' => 'What it does in one sentence.',
        'status' => 'in-progress', // used as a CSS badge class
        'link' => './my-project/',
    ],
];
```

## Adding Your Own Project Entry

1. Create a directory for the project (for example, `my-project/`).
2. Add a `README.md` inside it explaining setup and usage.
3. Add a row to the [Projects](#projects) table above.
4. If the project has a web UI, add a card to `$projects` in `public/index.php`.

## Disclaimer

Use these projects at your own risk. The author is not responsible for any
damage, data loss, costs, or unintended outcomes resulting from their use.
