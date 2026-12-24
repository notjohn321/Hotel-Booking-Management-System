
<?php
session_start();

$isAdmin = isset($_SESSION['admin']) && ($_SESSION['admin'] === true);

?>

<!-- Branding -->
<a class="navbar-brand navbar-button"
   href="/Hotel-Booking-Management-System/Pages/main.php">
    S&M Hotel Management
</a>

<?php if ($isAdmin): ?>

    <!-- Admin Navbar -->
    <div class="admin-navbar overlapping">
        <a href="/Hotel-Booking-Management-System/Pages/Admin/admin-manage-hotels.php" class="navbar-button">Manage Hotels</a>

        <a href="/Hotel-Booking-Management-System/Pages/Admin/admin-manage-reservations.php" class="navbar-button">Manage Reservations</a>

        <div class="dropdown">

            <button class="dropdown-button">Users</button>

            <div class="dropdown-content">
                <a href="/Hotel-Booking-Management-System/Pages/Admin/admin-manage-users.php">Manage Users</a>

                <a href="/Hotel-Booking-Management-System/Pages/Admin/admin-manage-guest-profiles.php">Manage Guest Profiles</a>
            </div>
        </div>

        <a href="/Hotel-Booking-Management-System/Pages/Admin/admin-manage-room-types.php" class="navbar-button">Manage Room Types</a>

        <a href="/Hotel-Booking-Management-System/Pages/Admin/admin-manage-rooms.php" class="navbar-button">Manage Rooms</a>
        
        <div class="settings-button">
            <a href="/Hotel-Booking-Management-System/Pages/User/user-settings.php">⚙️</a>
        </div>
    </div>

<?php else: ?>

    <!-- User Navbar -->
    <div class="user-navbar overlapping">
        <div class="dropdown">
            <button class="dropdown-button">Reservations</button>

            <div class="dropdown-content">
                <a href="/Hotel-Booking-Management-System/Pages/User/Booking/user-pick-hotel.php">Book New Reservation</a>

                <a href="/Hotel-Booking-Management-System/Pages/User/user-show-reservations.php">Show Reservations</a>
            </div>
        </div>

        <a href="/Hotel-Booking-Management-System/Pages/User/user-manage-guest-profiles.php" class="navbar-button">Manage Guest Profiles</a>

        <div class="settings-button">
            <a href="/Hotel-Booking-Management-System/Pages/User/user-settings.php">⚙️</a>
        </div>
    </div>

<?php endif; ?>
