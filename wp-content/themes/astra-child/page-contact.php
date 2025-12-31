<?php
/**
 * Template Name: Contact Us
 *
 * @package Astra Child
 */

get_header(); ?>

<div class="page-contact-wrapper">

    <!-- 1. Hero Section (Consistent with About Us) -->
    <section class="about-hero contact-hero">
        <div class="about-hero-overlay"></div>
        <div class="container h-100 flex-center">
            <div class="about-hero-content text-center fade-in-up">
                <span class="sub-heading">We'd Love to Hear From You</span>
                <h1>Connect with <br>Aham Sanatani</h1>
                <div class="hero-divider"></div>
            </div>
        </div>
    </section>

    <!-- 2. Contact Content -->
    <section class="section-common contact-content">
        <div class="container">
            <div class="contact-grid">
                
                <!-- Left Column: Contact Info -->
                <div class="contact-info-col">
                    <span class="section-badge">Get in Touch</span>
                    <h2 class="section-title text-left">Visit Our Store or Reach Out</h2>
                    <p class="lead-text">Experience the divinity firsthand. Our doors are always open for those seeking authentic puja essentials.</p>
                    
                    <div class="contact-details">
                        <!-- Address -->
                        <div class="c-info-item">
                            <div class="c-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="c-text">
                                <h3>Visit Us</h3>
                                <p>123 Spiritual Avenue, Near Main Temple,<br>Varanasi, Uttar Pradesh, 221001</p>
                            </div>
                        </div>
                        
                        <!-- Phone -->
                        <div class="c-info-item">
                            <div class="c-icon"><i class="fas fa-phone-alt"></i></div>
                            <div class="c-text">
                                <h3>Call Us</h3>
                                <p><a href="tel:+919876543210">+91 987 654 3210</a></p>
                                <p><a href="tel:+911234567890">+91 123 456 7890</a></p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="c-info-item">
                            <div class="c-icon"><i class="fas fa-envelope"></i></div>
                            <div class="c-text">
                                <h3>Email Us</h3>
                                <p><a href="mailto:namaste@ahamsanatani.com">namaste@ahamsanatani.com</a></p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="contact-social">
                        <h3>Follow Our Journey</h3>
                        <div class="social-icons">
                            <a href="#" class="s-icon"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="s-icon"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="s-icon"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Contact Form -->
                <div class="contact-form-col">
                    <div class="custom-contact-form">
                        <h3>Send us a Message</h3>
                        <form action="" method="post" class="user-form">
                            <div class="form-group">
                                <label for="c-name">Your Name</label>
                                <input type="text" id="c-name" name="c-name" placeholder="Enter your full name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="c-email">Your Email</label>
                                <input type="email" id="c-email" name="c-email" placeholder="Enter your email address" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="c-phone">Phone Number</label>
                                <input type="tel" id="c-phone" name="c-phone" placeholder="Enter your mobile number">
                            </div>
                            
                            <div class="form-group">
                                <label for="c-message">How can we help?</label>
                                <textarea id="c-message" name="c-message" rows="5" placeholder="Tell us about your requirements..." required></textarea>
                            </div>
                            
                            <button type="submit" class="btn-cta btn-block">Send Message <i class="fas fa-paper-plane"></i></button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3. Map Section -->
    <section class="contact-map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3606.873268574136!2d82.9869!3d25.3176!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjXCsDE5JzAzLjQiTiA4MsKwNTknMTIuOCJF!5e0!3m2!1sen!2sin!4v1635760000000!5m2!1sen!2sin" 
            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </section>

</div>

<?php get_footer(); ?>
