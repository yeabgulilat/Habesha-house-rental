<?php
require_once 'includes/config.php';

$page_title = 'About Us';
include 'includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <div class="page-header">
        <h1><i class="fas fa-info-circle"></i> About Habesha House Rental</h1>
    </div>

    <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; margin-bottom: 40px;">
            <div>
                <h2 style="color: var(--primary-color); margin-bottom: 20px;">Your Trusted Partner in Ethiopian Real Estate</h2>
                <p style="font-size: 1.1rem; line-height: 1.8; color: #666;">
                    Habesha House Rental is Ethiopia's premier online platform connecting property owners with tenants across the country. 
                    We make finding and renting properties simple, secure, and transparent.
                </p>
            </div>
            <div style="text-align: center;">
                <div style="width: 200px; height: 200px; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); 
                           border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                    <i class="fas fa-home" style="font-size: 4rem; color: white;"></i>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 40px;">
            <div style="text-align: center; padding: 30px; background: #f8f9fa; border-radius: 10px;">
                <div style="width: 60px; height: 60px; background: var(--primary-color); border-radius: 50%; 
                           display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i class="fas fa-users" style="color: white; font-size: 1.5rem;"></i>
                </div>
                <h3 style="color: var(--primary-color); margin-bottom: 10px;">Trusted Community</h3>
                <p style="color: #666;">Verified landlords and tenants creating a safe rental environment</p>
            </div>

            <div style="text-align: center; padding: 30px; background: #f8f9fa; border-radius: 10px;">
                <div style="width: 60px; height: 60px; background: var(--secondary-color); border-radius: 50%; 
                           display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i class="fas fa-search" style="color: white; font-size: 1.5rem;"></i>
                </div>
                <h3 style="color: var(--primary-color); margin-bottom: 10px;">Easy Search</h3>
                <p style="color: #666;">Advanced filters to find your perfect home quickly and easily</p>
            </div>

            <div style="text-align: center; padding: 30px; background: #f8f9fa; border-radius: 10px;">
                <div style="width: 60px; height: 60px; background: var(--accent-color); border-radius: 50%; 
                           display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                    <i class="fas fa-shield-alt" style="color: white; font-size: 1.5rem;"></i>
                </div>
                <h3 style="color: var(--primary-color); margin-bottom: 10px;">Secure Platform</h3>
                <p style="color: #666;">Safe and secure transactions with verified property listings</p>
            </div>
        </div>

        <div style="background: var(--primary-color); color: white; padding: 40px; border-radius: 10px; text-align: center;">
            <h2 style="margin-bottom: 20px;">Our Mission</h2>
            <p style="font-size: 1.2rem; line-height: 1.8; max-width: 800px; margin: 0 auto;">
                To revolutionize the Ethiopian rental market by providing a transparent, efficient, and user-friendly platform 
                that connects property owners with quality tenants, making the rental process seamless for everyone involved.
            </p>
        </div>

        <div style="margin-top: 40px; text-align: center;">
            <h2 style="color: var(--primary-color); margin-bottom: 30px;">Ready to Get Started?</h2>
            <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                <a href="register.php" class="btn btn-primary" style="padding: 15px 30px; font-size: 1.1rem;">
                    <i class="fas fa-user-plus"></i> Join as Tenant
                </a>
                <a href="register.php" class="btn btn-secondary" style="padding: 15px 30px; font-size: 1.1rem;">
                    <i class="fas fa-home"></i> List Your Property
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@media (max-width: 768px) {
    .container > div:first-child > div:first-child {
        grid-template-columns: 1fr !important;
        text-align: center;
    }
}
</style>

<?php include 'includes/footer.php'; ?>