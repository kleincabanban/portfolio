<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jeremy Cabanban | Portfolio</title>

    

<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">



</head>

<body>

    <!-- NAVIGATION -->
    <header>
        <nav class="container">
            <a href="#about" class="logo">Portfolio</a>

            <!-- Mobile hamburger menu -->
<button
    class="menu-toggle"
    id="menuToggle"
    type="button"
    aria-label="Toggle navigation menu"
    aria-expanded="false"
    aria-controls="navLinks">
    <span></span>
    <span></span>
    <span></span>
</button>

<!-- Navigation links -->
<div class="nav-links" id="navLinks">
    <a href="#about" class="active">About</a>
    <a href="#portfolio">Portfolio</a>
    <a href="#contact">Contact</a>
</div>
        </nav>
    </header>

    <main>

        <!-- ABOUT -->
        <section id="about">
            <div class="container">

                <div class="about-content">
                    <p class="intro">Hi, I am</p>

                    <h1 class="name">Jeremy Cabanban.</h1>

                    <h2 class="role">
                        IT Student
                    </h2>

                    <p class="about-description">
                        I’m an IT student at FEU Diliman focused on Animation and Game Development. I enjoy turning ideas into practical web systems and interactive game experiences, and I continue to grow through academic and personal projects. I’m looking for an internship where I can contribute to a development team, learn from real projects, and build useful digital experiences.
                    </p>

                    <a href="<?= base_url('assets/resume.pdf') ?>"
                       class="resume-btn"
                       target="_blank"
                       rel="noopener noreferrer">
                        View Resume
                    </a>
                </div>

                <!-- SKILLS -->
                <div class="skills-section">
                    <h3 class="subheading">Skills</h3>

                    <div class="skills-list">
                        <span class="skill">HTML</span>
                        <span class="skill">CSS</span>
                        <span class="skill">JavaScript</span>
                        <span class="skill">Python</span>
                        <span class="skill">C#</span>
                        <span class="skill">PHP</span>
                        <span class="skill">MySQL</span>
                    </div>
                </div>

                <!-- EDUCATION -->
                <div class="education-section">
                    <h3 class="subheading">Education</h3>

                    <div class="education-grid">

                        <div class="education-card">
                            <h3>
                                Bachelor of Information Technology
                                with Specialization in Animation
                                and Game Development
                            </h3>

                            <p>2023 - Present</p>
                            <p class="school">FEU Diliman</p>
                        </div>

                        <div class="education-card">
                            <h3>High School</h3>

                            <p>STEM</p>
                            <p>2021 - 2023</p>
                            <p class="school">Good Shepherd Cathedral School</p>
                        </div>

                    </div>
                </div>

                <!-- CERTIFICATION -->
                <div class="certification-section">
                    <h3 class="subheading">Certification</h3>

                    <div class="certification-container">
                        <img src="<?= base_url('assets/images/networking.png') ?>"
                          
                    </div>
                </div>

            </div>
        </section>

        <!-- PORTFOLIO -->
        <section id="portfolio">
    <div class="container">

        <h2 class="section-title">Portfolio</h2>

        <!-- PROJECT 1: PAWZZLE TAILS -->
        <div class="project">

            <!-- Clickable project image -->
            <a href="https://pawzzletails.site.je/"
               class="project-image"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Visit Pawzzle Tails website">

                <img
                    src="<?= base_url('assets/images/projects/pawzzletails.png') ?>"
                    alt="Pawzzle Tails Project">
            </a>

            <div class="project-details">

                <!-- Clickable project title -->
                <h3>
                    <a href="https://pawzzletails.site.je/"
                       target="_blank"
                       rel="noopener noreferrer">
                        Pawzzle Tails
                    </a>
                </h3>

                <div class="project-meta">
                    <span class="category">
                        Game Application/Promotional Website — Academic Project
                    </span>
                </div>

                <p>
                    An animal-welfare game where players solve
                    3D matching puzzles, collect helpful supplies,
                    and care for stray animals. Through its
                    interactive gameplay, the game introduces
                    players to compassion for animals and basic
                    animal-care concepts.
                </p>

            </div>
        </div>


        <!-- PROJECT 2: SUPERMERCADO -->
        <div class="project">

            <!-- Clickable project image -->
            <a href="https://supermercado.site.je/"
               class="project-image"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Visit Supermercado website">

                <img
                    src="<?= base_url('assets/images/projects/supermercado.png') ?>"
                    alt="Supermercado Project">
            </a>

            <div class="project-details">

                <!-- Clickable project title -->
                <h3>
                    <a href="https://supermercado.site.je/"
                       target="_blank"
                       rel="noopener noreferrer">
                        Supermercado
                    </a>
                </h3>

                <div class="project-meta">
                    <span class="category">
                        Web Development — Academic Project
                    </span>
                </div>

                <p>
                    Supermercado is a supermarket management
                    system that brings product browsing and
                    store operations together in one website.
                    Customers can explore products, add items
                    to a shopping cart, check out, and manage
                    orders, while administrators can oversee
                    product and inventory information.
                </p>

            </div>
        </div>


        <!-- PROJECT 3: GRABI -->
        <div class="project">

            <!-- Clickable project image -->
            <a href="https://grabi.ecommerceproj.online/"
               class="project-image"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Visit Grabi website">

                <img
                    src="<?= base_url('assets/images/projects/grabi.png') ?>"
                    alt="Grabi Project">
            </a>

            <div class="project-details">

                <!-- Clickable project title -->
                <h3>
                    <a href="https://grabi.ecommerceproj.online/"
                       target="_blank"
                       rel="noopener noreferrer">
                        Grabi
                    </a>
                </h3>

                <div class="project-meta">
                    <span class="category">
                        Web Development — Academic Project
                    </span>
                </div>

                <p>
                    Grabi is a grocery-shopping website that
                    lets customers browse available products
                    and organize their selections in a shopping
                    cart. Its checkout and order features
                    provide a convenient way to plan and
                    complete grocery purchases online.
                </p>

            </div>
        </div>


        <!-- PROJECT 4: KONEKTEDU -->
        <div class="project">

            <!-- Clickable project image -->
            <a href="https://www.youtube.com/watch?v=1XWlaqpA1Ps&feature=youtu.be"
               class="project-image"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Watch KonektEDU project video">

                <img
                    src="<?= base_url('assets/images/projects/konektedu.png') ?>"
                    alt="KonektEDU Project">
            </a>

            <div class="project-details">

                <!-- Clickable project title -->
                <h3>
                    <a href="https://www.youtube.com/watch?v=1XWlaqpA1Ps&feature=youtu.be"
                       target="_blank"
                       rel="noopener noreferrer">
                        KonektEDU
                    </a>
                </h3>

                <div class="project-meta">
                    <span class="category">
                        Web Prototype — Academic Project
                    </span>
                </div>

                <p>
                    KonektEDU is a learning-platform concept
                    designed to connect students, teachers,
                    and parents in one digital space. It
                    focuses on making it easier to explore
                    classes, access learning content, and
                    follow student progress.
                </p>

            </div>
        </div>

    </div>
</section>

        <!-- CONTACT -->
        <section id="contact">
            <div class="container">

                <h2 class="section-title">Contact</h2>

                <p class="contact-intro">
                    Have a question or want to work together?
                    Feel free to send me a message.
                </p>

<!-- CONTACT: Profile links and location -->
<div class="profile-links" aria-label="Profile and contact links">
    <a class="profile-item" href="https://github.com/JKlein-C"
       target="_blank" rel="noopener noreferrer">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 .8a11.2 11.2 0 0 0-3.54 21.83c.56.1.77-.24.77-.54v-2.1c-3.14.68-3.8-1.33-3.8-1.33-.51-1.3-1.25-1.65-1.25-1.65-1.02-.7.08-.69.08-.69 1.13.08 1.72 1.16 1.72 1.16 1 .1.75 2.1 3.16 1.48.1-.73.4-1.23.72-1.52-2.51-.29-5.15-1.26-5.15-5.6 0-1.24.44-2.25 1.16-3.04-.12-.29-.5-1.44.11-3 0 0 .95-.3 3.08 1.16a10.7 10.7 0 0 1 5.6 0c2.13-1.45 3.08-1.16 3.08-1.16.61 1.56.23 2.71.11 3 .72.79 1.16 1.8 1.16 3.04 0 4.35-2.64 5.3-5.16 5.59.41.36.77 1.05.77 2.12v3.14c0 .3.2.65.78.54A11.2 11.2 0 0 0 12 .8Z"/>
        </svg>
        <span>GitHub</span>
    </a>

    <a class="profile-item" href="https://www.linkedin.com/in/"
       target="_blank" rel="noopener noreferrer">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M20.45 2H3.55A1.55 1.55 0 0 0 2 3.55v16.9A1.55 1.55 0 0 0 3.55 22h16.9A1.55 1.55 0 0 0 22 20.45V3.55A1.55 1.55 0 0 0 20.45 2ZM8 19H5V9h3ZM6.5 7.65a1.75 1.75 0 1 1 0-3.5 1.75 1.75 0 0 1 0 3.5ZM19 19h-3v-4.87c0-1.16-.02-2.66-1.62-2.66-1.63 0-1.88 1.27-1.88 2.58V19h-3V9h2.88v1.37h.04A3.16 3.16 0 0 1 15.26 8c3.04 0 3.74 2 3.74 4.6Z"/>
        </svg>
        <span>LinkedIn</span>
    </a>

    <a class="profile-item" href="mailto:jeremykleincabanban@gmail.com">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Zm9 7.2L4.8 7h14.4L12 12.2ZM4 8.3v9.2h16V8.3l-7.4 5.2a1 1 0 0 1-1.2 0L4 8.3Z"/>
        </svg>
        <span>jeremykleincabanban@gmail.com</span>
    </a>

    <div class="profile-item profile-location">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 2a8 8 0 0 0-8 8c0 5.5 8 12 8 12s8-6.5 8-12a8 8 0 0 0-8-8Zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z"/>
        </svg>
        <span>Quezon City, PH</span>
    </div>
</div>

                <div class="contact-container">

                    <form id="contactForm" class="contact-form">

                        <?= csrf_field() ?>

                        <label for="name">Full Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter your name"
                            maxlength="100"
                            required>

                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            maxlength="254"
                            required>

                        <label for="message">Message</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            maxlength="5000"
                            placeholder="Write your message here..."
                            required></textarea>

                        <button type="submit" id="sendBtn">
                            Send Message
                        </button>

                        <p id="formStatus"
                           role="status"
                           aria-live="polite"></p>

                    </form>

                </div>
            </div>
        </section>

    </main>


    <script>

        /* =========================================================
   MOBILE NAVIGATION MENU
========================================================= */

const menuToggle = document.getElementById('menuToggle');
const navMenu = document.getElementById('navLinks');

// Open and close mobile menu
menuToggle.addEventListener('click', function() {

    const isOpen = navMenu.classList.toggle('show');

    menuToggle.classList.toggle('active', isOpen);

    menuToggle.setAttribute('aria-expanded', String(isOpen));
});

// Close menu after clicking a navigation link
navMenu.querySelectorAll('a').forEach(link => {

    link.addEventListener('click', function() {

        navMenu.classList.remove('show');
        menuToggle.classList.remove('active');
        menuToggle.setAttribute('aria-expanded', 'false');

    });

});

// Close menu when returning to desktop size
window.addEventListener('resize', function() {

    if (window.innerWidth > 768) {

        navMenu.classList.remove('show');
        menuToggle.classList.remove('active');
        menuToggle.setAttribute('aria-expanded', 'false');

    }

});

/* =========================================================
   HEADER BACKGROUND ON SCROLL
========================================================= */

const siteHeader = document.querySelector('header');

function updateHeaderBackground() {

    // Transparent only at the top of the About section
    if (window.scrollY <= 10) {
        siteHeader.classList.remove('scrolled');
    } else {
        siteHeader.classList.add('scrolled');
    }
}

// Detect scrolling
window.addEventListener(
    'scroll',
    updateHeaderBackground,
    { passive: true }
);

// Check when page loads
window.addEventListener('load', updateHeaderBackground);

// Run immediately
updateHeaderBackground();

        /* AUTOMATIC NAVIGATION HIGHLIGHT ON SCROLL */

        const navLinks = document.querySelectorAll('.nav-links a');
        const sections = document.querySelectorAll('main section');

        function updateActiveNavigation() {

            const scrollPosition = window.scrollY + 150;

            let currentSection = 'about';

            sections.forEach(section => {
                if (scrollPosition >= section.offsetTop) {
                    currentSection = section.id;
                }
            });

            // Highlight Contact when at the bottom of the page
            const atBottom =
                window.innerHeight + window.scrollY >=
                document.documentElement.scrollHeight - 5;

            if (atBottom) {
                currentSection = 'contact';
            }

            navLinks.forEach(link => {
                const target = link.getAttribute('href');

                link.classList.toggle(
                    'active',
                    target === '#' + currentSection
                );
            });
        }

        // Highlight while scrolling
        window.addEventListener(
            'scroll',
            updateActiveNavigation,
            { passive: true }
        );

        // Highlight on page load and resize
        window.addEventListener('load', updateActiveNavigation);
        window.addEventListener('resize', updateActiveNavigation);

        // Run immediately
        updateActiveNavigation();

        /* CONTACT FORM */

        document.getElementById('contactForm')
            .addEventListener('submit', async function(e) {

                e.preventDefault();

                const form = this;
                const button = document.getElementById('sendBtn');
                const status = document.getElementById('formStatus');

                button.disabled = true;
                button.textContent = 'Sending...';
                status.textContent = '';

                try {
                    const response = await fetch(
                        "<?= site_url('contact/send') ?>",
                        {
                            method: 'POST',
                            body: new FormData(form),
                            headers: {
                                'Accept': 'application/json'
                            }
                        }
                    );

                    const result = await response.json();

                    if (!response.ok) {
                        throw new Error(
                            result.message || 'Failed to send message.'
                        );
                    }

                    status.textContent =
                        "Thank you! I'll get back to you soon.";

                    status.style.color = '#16a34a';

                    // Clear form after successful submission
                    form.reset();

                } catch (error) {

                    status.textContent =
                        error.message || 'Something went wrong.';

                    status.style.color = '#dc2626';

                } finally {

                    button.disabled = false;
                    button.textContent = 'Send Message';

                }
            });
    </script>

</body>
</html>
