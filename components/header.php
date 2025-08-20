<link rel="stylesheet" href="../css/header.css">
<?php include '../assests/session.php'; ?>

<?php

include '../assests/connection.php';

if (isset($message)) {
    foreach ($message as $message) {
        echo '
        <div class="message">
           <span>' . $message . '</span>
           <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
        ';
    }
}
?>

<header class="header">
    <section class="flex">
    <?php
$page = basename($_SERVER['PHP_SELF']);
$landing_pages = ['index.php', 'login.php', 'signup.php', 'about.php', 'contact.php'];
$logo_link = in_array($page, $landing_pages) ? '../patient/index.php' : '../patient/home.php';
?>

<a href="<?= $logo_link ?>" class="logo"><i class="fa-solid fa-stethoscope"></i> Care Compass Hospitals</a>

<?php
$page = basename($_SERVER['PHP_SELF']);
$is_logged_in = isset($_SESSION['user']) && $_SESSION['user'] != '';
$public_pages = ['index.php', 'login.php', 'signup.php', 'about.php', 'contact.php'];
?>

<!-- Updated Navigation -->
<nav class="navbar">
    <?php if (in_array($page, $public_pages)): ?>
        <a class="nav-link" href="../patient/about.php">About</a>
        <a class="nav-link" href="../patient/contact.php">Contact</a>

    <?php elseif ($is_logged_in): ?>
        <a class="nav-link" href="../patient/doctors.php">Doctors</a>
        <a class="nav-link" href="../patient/schedule.php">Scheduled Sessions</a>
        <a class="nav-link" href="../patient/appointment.php">My Bookings</a>
        <a class="nav-link" href="../patient/contact2.php">Contact</a>

    <?php else: ?>
        <a class="nav-link" href="../patient/doctors.php">All Doctors</a>
        <a class="nav-link" href="../patient/schedule.php">Scheduled Sessions</a>
        <a class="nav-link" href="../patient/about.php">About</a>
        <a class="nav-link" href="../patient/contact.php">Contact</a>
    <?php endif; ?>
</nav>

        <div class="icons">
            <div id="user-btn" class="fas fa-user"></div>
        </div>

        <!-- Updated Profile Container -->
        <div class="profile" style="display: none;">
            <?php

            if (isset($_SESSION['user']) && $_SESSION['user'] != '') {
                $useremail = $_SESSION['user'];
                include '../assests/connection.php';
                $stmt = $database->prepare("SELECT pname FROM patient WHERE pemail = ?");
                $stmt->bind_param("s", $useremail);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    $user = $result->fetch_assoc();
                    echo '<p class="name">' . htmlspecialchars($user['pname']) . '</p>';
                    echo '<div class="flex">';
                    echo '<div class="profile-buttons">';
                    echo '<a href="../patient/settings.php" class="btn">Settings</a>';
                    echo '<a href="../login-register/logout.php" onclick="return confirm(\'logout from this website?\');" class="delete-btn">Logout</a>';
                    echo '</div>';
                    
                } else {
                    echo '<p class="name">User not found!</p>';
                }
            } else {
                echo '<p class="name">Please login first!</p>';
                echo '<a href="../login-register/login.php" class="btn">Login</a>';
            }
            ?>
        </div>
    </section>
</header>

<script>
    document.getElementById('user-btn').onclick = function () {
        const profile = document.querySelector('.profile');
        profile.style.display = profile.style.display === 'block' ? 'none' : 'block';
    };

    document.addEventListener('DOMContentLoaded', () => {
        const navLinks = document.querySelectorAll('.nav-link');

        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                navLinks.forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
            });

            const currentSection = location.pathname.split("/").pop();
            if (link.getAttribute("href").includes(currentSection)) {
                link.classList.add("active");
            }
        });
    });
</script>

<script>
document.getElementById('user-btn').onclick = function() {
    var profile = document.querySelector('.profile');
    if (profile.style.display === 'block') {
        profile.style.display = 'none';
    } else {
        profile.style.display = 'block';
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const navLinks = document.querySelectorAll('.nav-link');

    // Add click event to update active link
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            // Remove 'active' class from all links
            navLinks.forEach(nav => nav.classList.remove('active'));

            // Add 'active' class to the clicked link
            this.classList.add('active');
        });
    });

    // Function to update active link based on scroll position
    const updateActiveLinkOnScroll = () => {
        let currentSection = '';
        const sections = document.querySelectorAll('section[id]');

        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            if (scrollY >= sectionTop - 150) {
                currentSection = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href').includes(`#${currentSection}`)) {
                link.classList.add('active');
            }
        });
    };

    // Add scroll event listener
    window.addEventListener('scroll', updateActiveLinkOnScroll);

    // Initial call to set active link based on scroll position
    updateActiveLinkOnScroll();
});
</script>