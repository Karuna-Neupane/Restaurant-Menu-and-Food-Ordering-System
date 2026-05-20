<?php
session_start();
require '../config/db.php';
require '../includes/functions.php';
include '../includes/header.php';
?>

<div class="main-content">
    <div class="container">
        <h2>Welcome to Our Restaurant 🍽️</h2>

        <!-- Features Section -->
        <h3>Our Features</h3>
        <div class="features">
            <div class="feature">
                <h4>Delicious Food</h4>
                <p>Freshly prepared meals using the finest ingredients.</p>
            </div>

            <div class="feature">
                <h4>Cozy Ambience</h4>
                <p>A welcoming and comfortable environment where you can relax and enjoy your meal.</p>
            </div>

            <div class="feature">
                <h4>Friendly Staff</h4>
                <p>Professional and courteous team ready to provide attentive service at all times.</p>
            </div>

            <div class="feature">
                <h4>Clean & Hygienic</h4>
                <p>Spotless dining and kitchen areas to ensure a safe and pleasant experience.</p>
            </div>

            <div class="feature">
                <h4>Private Dining</h4>
                <p>Exclusive rooms and quiet corners for business meetings, celebrations, or intimate gatherings.</p>
            </div>

            <div class="feature">
                <h4>Variety of Cuisine</h4>
                <p>Offering local, continental, and fusion dishes to satisfy every palate.</p>
            </div>

            <div class="feature">
                <h4>Fast & Efficient Service</h4>
                <p>Orders delivered promptly without compromising quality or taste.</p>
            </div>

            <div class="feature">
                <h4>Online Ordering</h4>
                <p>Easy and convenient online reservation and delivery options at your fingertips.</p>
            </div>

            <div class="feature">
                <h4>Live Entertainment</h4>
                <p>Enjoy music, cultural performances, and themed events for a memorable dining experience.</p>
            </div>

            <div class="feature">
                <h4>Accessible Facilities</h4>
                <p>Wheelchair-friendly seating and amenities for all guests.</p>
            </div>

            <div class="feature">
                <h4>Wi-Fi Access</h4>
                <p>Stay connected with free high-speed internet while enjoying your meal or drinks.</p>
            </div>

            <div class="feature">
                <h4>Special Discounts</h4>
                <p>Exclusive deals and offers for our valued customers.</p>
            </div>
        </div>
    </div>
</div>


<?php include '../includes/footer.php'; ?>