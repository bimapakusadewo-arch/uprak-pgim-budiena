<?php
// Data portofolio. Ubah isi bagian ini sesuai informasi dan karya milikmu.
$profile = [
    "name" => "Bima Pakusadewo",
    "role" => "Aspiring Programmer & Game Developer",
    "tagline" => "I build things for the web, create games, and turn ideas into experiences.",
    "location" => "Depok, Indonesia",
    "email" => "bimapakusadewo@gmail.com",
    "whatsapp" => "088809607573",
    "whatsapp_url" => "https://wa.me/6288809607573",
];

$skills = [
    ["name" => "HTML & CSS", "level" => "Building the web"],
    ["name" => "PHP", "level" => "Backend fundamentals"],
    ["name" => "JavaScript", "level" => "Interactive websites"],
    ["name" => "Godot", "level" => "Game development"],
    ["name" => "Video Editing", "level" => "Motion & creative editing"],
    ["name" => "UI Design", "level" => "Learning by building"],
];

$projects = [
    [
        "number" => "01",
        "title" => "Lab Schedule System",
        "type" => "Web Development",
        "description" => "A school project for managing room schedules and booking requests.",
        "stack" => "PHP · MySQL · HTML · CSS",
        "url" => "#"
    ],
    [
        "number" => "02",
        "title" => "Game Experiments",
        "type" => "Game Development",
        "description" => "Small experiments and prototypes made while learning game development.",
        "stack" => "Godot · Scratch · Construct",
        "url" => "#"
    ],
];

$games = [
    [
        "title" => "My Scratch Game",
        "engine" => "Scratch",
        "description" => "A Scratch project embedded so visitors can play it on this page.",
        "mode" => "scratch",
        "src" => "https://scratch.mit.edu/projects/1444808112/embed"
    ],
    [
        "title" => "My Construct Game",
        "engine" => "Construct 3",
        "description" => "A game exported as HTML5 and hosted inside this portfolio.",
        "mode" => "construct",
        "src" => "games/construct-game/index.html"
    ],
];

$websites = [
    [
        "title" => "News.com",
        "category" => "Web Development",
        "description" => "A news website with home, trending, politics, sports, and world news pages.",
        "stack" => "HTML · CSS · JavaScript",
        "url" => "web%20berita/index.html"
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Bima Pakusadewo's personal portfolio — web development, game development, and creative works.">
    <meta name="theme-color" content="#10251c">
    <title><?= htmlspecialchars($profile["name"]) ?> — Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="grain"></div>
    <header class="site-header">
        <a class="brand" href="#home" aria-label="Bima home">
            <span class="brand-fruit"><i></i></span>
            <span>bima<span class="brand-dot">.</span></span>
        </a>
        <button class="menu-toggle" aria-label="Open navigation" aria-expanded="false">☰</button>
        <nav class="nav">
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#games">Games</a>
            <a href="#web">Web</a>
            <a class="nav-contact" href="#contact">Let's talk <span>↗</span></a>
        </nav>
    </header>

    <main>
        <section class="hero section-wrap" id="home">
            <div class="hero-copy">
                <div class="eyebrow"><span class="status-dot"></span> AVAILABLE FOR LEARNING & COLLABORATION</div>
                <p class="hello">HELLO, WORLD! I'M</p>
                <h1><?= str_replace(' ', '<br>', htmlspecialchars($profile["name"])) ?><span class="hero-period">.</span></h1>
                <h2><?= htmlspecialchars($profile["role"]) ?></h2>
                <p class="hero-text"><?= htmlspecialchars($profile["tagline"]) ?></p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#projects">Explore my work <span>↘</span></a>
                    <a class="text-link" href="#about">More about me <span>→</span></a>
                </div>
                <div class="hero-meta">
                    <span>BASED IN <?= strtoupper(htmlspecialchars($profile["location"])) ?></span>
                    <span class="meta-line"></span>
                    <span>CREATIVE MIND, DEV HANDS</span>
                </div>
            </div>
            <div class="hero-art" aria-label="Decorative melon illustration">
                <div class="orbit orbit-one"></div>
                <div class="orbit orbit-two"></div>
                <div class="melon melon-large"><span class="melon-shine"></span><span class="melon-leaf"></span></div>
                <div class="melon melon-small"><span class="melon-shine"></span></div>
                <div class="spark spark-one">✳</div>
                <div class="spark spark-two">✦</div>
                <div class="art-label">FRESH IDEAS<br>GROW HERE.</div>
                <div class="art-caption">EST. 20XX / BIMA STUDIO</div>
            </div>
            <a class="scroll-cue" href="#about"><span></span> SCROLL TO EXPLORE</a>
        </section>

        <section class="about section-wrap section-block" id="about">
            <div class="section-kicker">01 / A LITTLE INTRO</div>
            <div class="section-heading-row">
                <h2>Not just code.<br><span>A little creativity too.</span></h2>
                <div class="melon-stamp"><span>🍈</span><small>100%<br>FRESH</small></div>
            </div>
            <div class="about-grid">
                <p class="about-lead">I'm a student who enjoys building digital things — from websites and small games to video edits and visual experiments.</p>
                <div class="about-detail">
                    <p>I like learning by making things. Sometimes that means writing code, sometimes it means experimenting with visuals, and sometimes it means figuring out why something refuses to work. That's part of the process.</p>
                    <p>This portfolio is a collection of what I've learned, what I've made, and what I want to build next.</p>
                    <div class="about-facts">
                        <div><span>01</span><b>Curious by default</b></div>
                        <div><span>02</span><b>Learning through projects</b></div>
                        <div><span>03</span><b>Always experimenting</b></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="skills section-wrap section-block" id="skills">
            <div class="section-kicker">02 / MY TOOLKIT</div>
            <div class="section-heading-row">
                <h2>Things I'm<br><span>learning & using.</span></h2>
                <p class="section-aside">A growing toolkit. Still learning, still improving, one project at a time.</p>
            </div>
            <div class="skills-grid">
                <?php foreach ($skills as $index => $skill): ?>
                    <article class="skill-card">
                        <span class="skill-number">0<?= $index + 1 ?></span>
                        <h3><?= htmlspecialchars($skill["name"]) ?></h3>
                        <p><?= htmlspecialchars($skill["level"]) ?></p>
                        <span class="skill-arrow">↗</span>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="projects section-wrap section-block" id="projects">
            <div class="section-kicker">03 / SELECTED WORK</div>
            <div class="section-heading-row">
                <h2>Built with<br><span>curiosity.</span></h2>
                <p class="section-aside">A few projects, experiments, and things I've made along the way.</p>
            </div>
            <div class="project-list">
                <?php foreach ($projects as $project): ?>
                    <article class="project-row">
                        <span class="project-number"><?= htmlspecialchars($project["number"]) ?></span>
                        <div class="project-main">
                            <span class="project-type"><?= htmlspecialchars($project["type"]) ?></span>
                            <h3><?= htmlspecialchars($project["title"]) ?></h3>
                            <p><?= htmlspecialchars($project["description"]) ?></p>
                            <span class="project-stack"><?= htmlspecialchars($project["stack"]) ?></span>
                        </div>
                        <a class="round-link" href="<?= htmlspecialchars($project["url"]) ?>" aria-label="Open <?= htmlspecialchars($project["title"]) ?>">↗</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="games section-wrap section-block" id="games">
            <div class="section-kicker">04 / PLAYABLE CORNER</div>
            <div class="section-heading-row">
                <h2>Press play.<br><span>Stay a while.</span></h2>
                <p class="section-aside">Small games and experiments. Pick one and try it right here.</p>
            </div>
            <div class="games-grid">
                <?php foreach ($games as $index => $game): ?>
                    <article class="game-card">
                        <div class="game-card-top">
                            <span class="game-engine"><?= htmlspecialchars($game["engine"]) ?></span>
                            <span class="game-index">GAME / 0<?= $index + 1 ?></span>
                        </div>
                        <h3><?= htmlspecialchars($game["title"]) ?></h3>
                        <p><?= htmlspecialchars($game["description"]) ?></p>
                        <button class="button button-dark play-button"
                            data-game-src="<?= htmlspecialchars($game["src"]) ?>"
                            data-game-title="<?= htmlspecialchars($game["title"]) ?>">
                            Play game <span>▶</span>
                        </button>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="small-note">Scratch games use an online embed. Construct games need an HTML5 export inside the <code>games</code> folder.</p>
        </section>

        <section class="web section-wrap section-block" id="web">
            <div class="section-kicker">05 / ON THE WEB</div>
            <div class="section-heading-row">
                <h2>Built for<br><span>the web.</span></h2>
                <p class="section-aside">A website project I built while learning — real layout, real content, and a little interactivity.</p>
            </div>
            <div class="web-grid">
                <?php foreach ($websites as $site): ?>
                    <article class="web-card">
                        <div class="web-frame">
                            <div class="web-frame-bar"><span></span><span></span><span></span><em><?= htmlspecialchars($site["url"]) ?></em></div>
                            <iframe src="<?= htmlspecialchars($site["url"]) ?>" title="<?= htmlspecialchars($site["title"]) ?>" loading="lazy"></iframe>
                        </div>
                        <div class="web-info">
                            <div>
                                <span class="web-type"><?= htmlspecialchars($site["category"]) ?></span>
                                <h3><?= htmlspecialchars($site["title"]) ?></h3>
                                <p><?= htmlspecialchars($site["description"]) ?></p>
                                <span class="web-stack"><?= htmlspecialchars($site["stack"]) ?></span>
                            </div>
                            <a class="round-link" href="<?= htmlspecialchars($site["url"]) ?>" target="_blank" rel="noopener" aria-label="Open <?= htmlspecialchars($site["title"]) ?>">↗</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="experience section-wrap section-block" id="experience">
            <div class="section-kicker">06 / EXPERIENCE</div>
            <div class="experience-card">
                <div>
                    <span class="project-type">INTERNSHIP / PKL</span>
                    <h2>Faculty of Engineering<br><span>Universitas Indonesia</span></h2>
                </div>
                <div class="experience-copy">
                    <p>Data Entry — Department of Engineering, FTUI.</p>
                    <p>An opportunity to experience a professional work environment, practice accuracy, and learn how teams handle real data and daily workflows.</p>
                </div>
            </div>
        </section>

        <section class="contact section-wrap section-block" id="contact">
            <div class="contact-panel">
                <div class="section-kicker">07 / YOUR TURN</div>
                <h2>Have an idea?<br><span>Let's make it real.</span></h2>
                <p>Open to conversations, learning opportunities, and creative collaborations.</p>
                <div class="contact-actions">
                    <a class="button button-primary" href="mailto:<?= htmlspecialchars($profile["email"]) ?>">Email me <span>↗</span></a>
                    <a class="button button-dark" href="<?= htmlspecialchars($profile["whatsapp_url"]) ?>" target="_blank" rel="noopener">WhatsApp <span>↗</span></a>
                </div>
                <p class="contact-detail"><?= htmlspecialchars($profile["email"]) ?> · <?= htmlspecialchars($profile["whatsapp"]) ?></p>
                <div class="contact-fruit">🍈</div>
            </div>
        </section>
    </main>

    <footer class="footer section-wrap">
        <a class="brand" href="#home"><span class="brand-fruit"><i></i></span><span>bima<span class="brand-dot">.</span></span></a>
        <p>Grown with curiosity. © <?= date("Y") ?> Bima Pakusadewo.</p>
        <a href="#home">BACK TO TOP ↑</a>
    </footer>

    <div class="game-modal" id="gameModal" aria-hidden="true">
        <div class="modal-backdrop" data-close-modal></div>
        <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <div class="modal-header">
                <div><span class="section-kicker">NOW PLAYING</span><h2 id="modalTitle">Game title</h2></div>
                <button class="modal-close" data-close-modal aria-label="Close game">×</button>
            </div>
            <div class="game-screen">
                <iframe id="gameFrame" src="about:blank" title="Playable game" allow="fullscreen; autoplay" allowfullscreen></iframe>
            </div>
            <p class="modal-tip">Tip: use the game's controls. Press Esc or the close button to return to the portfolio.</p>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
