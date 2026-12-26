<?php
$projects = [
    [
        'name' => 'CSV / JSON Converter',
        'description' => 'Paste CSV or JSON and convert between the two formats right in the browser. No data leaves the page.',
        'status' => 'complete',
        'link' => 'converter.php',
    ],
    [
        'name' => 'Coming Soon',
        'description' => 'The first experiment is still cooking. Check back soon for something weird and wonderful.',
        'status' => 'planned',
        'link' => '#',
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Random-ass-projects — a collection of experimental and AI-powered projects built for learning and fun.">
    <title>Random-ass-projects</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="#top">
                <span class="brand-mark">RA</span>
                <span class="brand-name">Random-ass-projects</span>
            </a>
            <nav class="site-nav" aria-label="Main navigation">
                <a href="#projects">Projects</a>
                <a href="#about">About</a>
                <a href="#disclaimer">Disclaimer</a>
            </nav>
        </div>
    </header>

    <main id="top">
        <section class="hero">
            <div class="container hero-inner">
                <p class="eyebrow">Experiments &amp; AI side quests</p>
                <h1>Random ideas, <span class="accent">actually built.</span></h1>
                <p class="lead">
                    A growing collection of experimental and AI-powered projects.
                    Things here may be incomplete, change often, or behave
                    unexpectedly &mdash; and that&rsquo;s the point.
                </p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="#projects">Browse projects</a>
                    <a class="btn btn-ghost" href="#about">What is this?</a>
                </div>
            </div>
            <div class="hero-glow" aria-hidden="true"></div>
        </section>

        <section id="projects" class="section">
            <div class="container">
                <div class="section-head">
                    <h2>Projects</h2>
                    <p>New experiments are added as they get finished.</p>
                </div>

                <div class="project-grid">
                    <?php foreach ($projects as $project): ?>
                        <article class="project-card">
                            <div class="project-card-top">
                                <h3><?= htmlspecialchars($project['name']) ?></h3>
                                <span class="badge badge-<?= htmlspecialchars($project['status']) ?>">
                                    <?= htmlspecialchars(ucfirst($project['status'])) ?>
                                </span>
                            </div>
                            <p><?= htmlspecialchars($project['description']) ?></p>
                            <a class="project-link" href="<?= htmlspecialchars($project['link']) ?>">
                                View project <span aria-hidden="true">&rarr;</span>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="about" class="section section-alt">
            <div class="container about-grid">
                <div>
                    <h2>About</h2>
                    <p>
                        Random-ass-projects is a playground for learning and
                        experimentation. Each project lives in its own directory
                        with its own setup instructions, so you can poke at one
                        without touching the rest.
                    </p>
                    <p>
                        Nothing here is production-ready. The goal is curiosity:
                        try an idea, break it, learn something, repeat.
                    </p>
                </div>
                <ul class="feature-list">
                    <li>
                        <strong>Self-contained</strong>
                        <span>Every project ships with its own docs and setup.</span>
                    </li>
                    <li>
                        <strong>Built to learn</strong>
                        <span>Experiments over polish, questions over answers.</span>
                    </li>
                    <li>
                        <strong>Always growing</strong>
                        <span>New ideas land here as they get finished.</span>
                    </li>
                </ul>
            </div>
        </section>

        <section id="disclaimer" class="section">
            <div class="container">
                <div class="notice">
                    <h2>Disclaimer</h2>
                    <p>
                        Use these projects at your own risk. The author is not
                        responsible for any damage, data loss, costs, or
                        unintended outcomes resulting from their use.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p>&copy; <?= date('Y') ?> Random-ass-projects</p>
            <p class="footer-note">Made for learning, not for production.</p>
        </div>
    </footer>
</body>
</html>
