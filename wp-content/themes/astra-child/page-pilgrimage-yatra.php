<?php
/**
 * Template Name: Pilgrimage & Yatra Services
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header(); ?>

    <!-- Hero Section (Matches About Us) -->
    <section class="about-hero yatra-page-hero">
        <div class="about-hero-overlay"></div>
        <div class="container h-100 flex-center">
            <div class="about-hero-content text-center fade-in-up">
                <h1>Pilgrimage & Yatra Services</h1>
                <div class="hero-divider" style="margin: 0 auto 30px;"></div>
                <p class="lead-text text-white" style="font-size: 1.2rem; max-width: 800px; margin: 0 auto; line-height: 1.6;">Embark on spiritual journeys to sacred destinations. We organize well-planned yatras to Chardham, Kashi, Ayodhya, and other holy places with comfortable arrangements, experienced guides, and complete spiritual support for a divine experience.</p>
            </div>
        </div>
    </section>

    <div class="pilgrimage-container">
        <!-- Yatra Cards Grid -->
        <section class="pilgrimage-grid-section section-common">
            <div class="ast-container">
                <div class="yatra-grid">
                    <?php
                    $yatras = array(
                        array(
                            'title' => '4 Dham Yatra',
                            'desc'  => 'Experience the divine journey to Yamunotri, Gangotri, Kedarnath, and Badrinath. Spiritual liberation awaits.',
                            'image' => '/wp-content/uploads/2025/12/Char-Dham.webp'
                        ),
                        array(
                            'title' => 'Haridwar & Rishikesh',
                            'desc'  => 'Take a dip in the holy Ganges and witness the mesmerizing Ganga Aarti in the yoga capital of the world.',
                            'image' => '/wp-content/uploads/2025/12/Haridwar-Rishikesh.webp'
                        ),
                        array(
                            'title' => 'Ayodhya',
                            'desc'  => 'Visit the birthplace of Lord Rama. Discover the magnificent Ram Mandir and ancient temples of devotion.',
                            'image' => '/wp-content/uploads/2025/12/Ayodhya.webp'
                        ),
                        array(
                            'title' => 'Vrindavan & 84 Kos',
                            'desc'  => 'Walk the sacred path of Lord Krishna. Immerse yourself in the divine love and leelas of Braj Bhoomi.',
                            'image' => '/wp-content/uploads/2025/12/Vrindavan-84-Cos.webp'
                        ),
                        array(
                            'title' => 'Jaipur & Khatu Shyam Ji',
                            'desc'  => 'Seek blessings from Khatu Shyam Ji and explore the royal spiritual heritage of the Pink City.',
                            'image' => '/wp-content/uploads/2025/12/Jaypur-Khatu-Shaym.webp'
                        ),
                        array(
                            'title' => 'Vaishno Devi',
                            'desc'  => 'A trek of faith to the Holy Shrine of Mata Vaishno Devi. Feel the power of the divine mother.',
                            'image' => '/wp-content/uploads/2025/12/Vaishno-devi.webp'
                        ),
                        array(
                            'title' => 'Varanasi (Kashi)',
                            'desc'  => 'The oldest living city on earth. Witness the cycle of life and death, and find inner peace at the ghats.',
                            'image' => '/wp-content/uploads/2025/12/Varanas-Kashi-.webp'
                        ),
                        array(
                            'title' => 'Kurukshetra',
                            'desc'  => 'The land of the Bhagavad Gita. Visit the Brahma Sarovar and Jyotisar where Krishna guided Arjuna.',
                            'image' => '/wp-content/uploads/2025/12/KURUKSHETRA.webp'
                        )
                    );

                    foreach ( $yatras as $yatra ) : 
                        // WhatsApp number and message
                        $whatsapp_number = '917302660155'; // Format: country code + number without spaces or special characters
                        $whatsapp_message = urlencode( 'Hello, I am interested in booking the ' . $yatra['title'] . ' Yatra. Please provide more details.' );
                        $whatsapp_link = 'https://wa.me/' . $whatsapp_number . '?text=' . $whatsapp_message;
                    ?>
                        <div class="yatra-card">
                            <div class="yatra-card-image-wrapper">
                                <img src="<?php echo esc_url( $yatra['image'] ); ?>" alt="<?php echo esc_attr( $yatra['title'] ); ?>" class="yatra-card-img">
                            </div>
                            <div class="yatra-card-content">
                                <h3 class="yatra-card-title"><?php echo esc_html( $yatra['title'] ); ?></h3>
                                <p class="yatra-card-desc"><?php echo esc_html( $yatra['desc'] ); ?></p>
                                <a href="<?php echo esc_url( $whatsapp_link ); ?>" class="yatra-book-btn" target="_blank" rel="noopener noreferrer">Book Now</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </div>

<?php get_footer(); ?>
