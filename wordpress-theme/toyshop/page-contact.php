<?php
/**
 * Template Name: Contact
 * Contact page. Ported from front-end/html/contact_1.html.
 * Also used automatically for a page with the slug "contact".
 *
 * @package toyshop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
    <div class="h6 pb-2 mb-4 mt-5 pagi">
        <div class="d-flex justify-content-between max">
            <div class="ps-2"><a href="<?php echo toyshop_url( 'home' ); ?>" id="pages"><?php esc_html_e( 'Home', 'toyshop' ); ?></a>
                <span>&gt;</span>
                <span class="text-custom-primary"><?php the_title(); ?></span>
            </div>
        </div>
    </div>
    <div class="border mb-5"></div>

    <div class="max stacked-centering mb-5">
        <div class="container-fluid contact-holder stacked-centering">
            <h2 class="contact-title ">
                Get In Touch
            </h2>
            <span class="entry-text stacked-centering">Have a question about a toy, an order or a delivery?<br>Call, write or drop by: we are happy to help.</span>
        </div>
        <div class="container-fluid mt-5 p-0">
            <div class="container-fluid p-0">
                <div class="row mb-5">
                    <div class="col-12 col-lg-4 full-width-1090 reappear">
                        <div class="card p-1 mb-3 cotainer-fluid ">
                            <div class="row g-0 ">
                                <div class="col-3 flex-center">
                                    <div class="round-contact  light-shop-primary-bg">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor"
                                            class="reappear-target text-custom-primary w-50">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M14.25 9.75v-4.5m0 4.5h4.5m-4.5 0 6-6m-3 18c-8.284 0-15-6.716-15-15V4.5A2.25 2.25 0 0 1 4.5 2.25h1.372c.516 0 .966.351 1.091.852l1.106 4.423c.11.44-.054.902-.417 1.173l-1.293.97a1.062 1.062 0 0 0-.38 1.21 12.035 12.035 0 0 0 7.143 7.143c.441.162.928-.004 1.21-.38l.97-1.293a1.125 1.125 0 0 1 1.173-.417l4.423 1.106c.5.125.852.575.852 1.091V19.5a2.25 2.25 0 0 1-2.25 2.25h-2.25Z" />
                                        </svg>

                                    </div>
                                </div>
                                <div class="col-9">
                                    <div class="card-body ps-1">
                                        <span class="card-title ">Phone Number</span>
                                        <p class="card-text mb-1 mt-1">+879 9790 0980</p>
                                        <p class="card-text mb-1 mt-1">+879 9790 0980</p>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 full-width-1090 reappear">
                        <div class="card p-1 mb-3 ">
                            <div class="row g-0 w-100">
                                <div class="col-3 flex-center">
                                    <div class="round-contact light-shop-primary-bg ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor"
                                            class="reappear-target text-custom-primary w-50">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                        </svg>

                                    </div>
                                </div>
                                <div class="col-9">
                                    <div class="card-body ps-1">
                                        <span class="card-title ">Mail ID</span>
                                        <p class="card-text mb-1 mt-1">toyshop@gmail.com</p>
                                        <p class="card-text mb-1 mt-1">toyshop@gmail.com</p>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 full-width-1090 reappear">
                        <div class="card p-1 mb-3 cotainer-fluid">
                            <div class="row  g-0 w-100">
                                <div class="col-3 flex-center">
                                    <div class="round-contact light-shop-primary-bg">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor"
                                            class="reappear-target text-custom-primary w-50">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>


                                    </div>
                                </div>
                                <div class="col-9">
                                    <div class="card-body ps-1">
                                        <span class="card-title ">Address Place</span>
                                        <p class="card-text mb-1 mt-1">
                                            1251 Melville Street </p>
                                        <p class="card-text mb-1 mt-1">
                                            Memphis, TN 38118 </p>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid p-0">
                <div class="row g-2 mb-5">
                    <div class="col-lg-5 col-12full-width-1090 ">
                        <div class="card p-5">
                            <div class="card-body p-0">
                                <h2 class="contact-title ">
                                    Open Hours
                                </h2>
                                <h6 class=" mb-2 text-muted">Visit the shop or call us during these hours.</h6>
                                <div class="container-fluid p-0 mt-4">
                                    <ul class="open-hours d-block p-0">

                                        <li
                                            class="open-item d-flex align-items-center justify-content-between w-100 mb-4">
                                            Monday<span>8:00 am - 10:00 pm</span>
                                        </li>
                                        <li
                                            class="open-item d-flex align-items-center justify-content-between w-100 mb-4">
                                            Tuesday<span>11:00 am - 12:00 pm</span></li>
                                        <li
                                            class="open-item d-flex align-items-center justify-content-between w-100 mb-4">
                                            Wednesday<span>7:00 am - 3:00 pm</span></li>
                                        <li
                                            class="open-item d-flex align-items-center justify-content-between w-100 mb-4">
                                            Thursday<span>7:00 am - 3:00 pm</span></li>
                                        <li
                                            class="open-item d-flex align-items-center justify-content-between w-100 mb-4">
                                            Friday<span>7:00 am - 3:00 pm</span></li>
                                        <li
                                            class="open-item d-flex align-items-center justify-content-between w-100 mb-4">
                                            Saturday<span>7:00 am - 3:00 pm</span></li>
                                        <li
                                            class="open-item d-flex align-items-center justify-content-between w-100 mb-4">
                                            Sunday<span class="text-danger">Off Day</span></li>
                                    </ul>





                                </div>
                            </div>
                        </div>
                    </div>
                    <div class=" col-lg-7 col-12full-width-1090">
                        <div class="card h-100 p-5">
                            <div class="card-body p-0">
                                <h2 class="contact-title ">
                                    Send Message
                                </h2>
                                <h6 class=" mb-2 text-muted"><?php esc_html_e( 'Questions about an order or a toy? Send us a message and we will reply within one business day.', 'toyshop' ); ?></h6>
                                <form id="contact-form" class="container-fluid p-0 mt-3 mb-4" method="post"
                                    action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                                    <input type="hidden" name="action" value="toyshop_contact">
                                    <?php wp_nonce_field( 'toyshop_contact', 'toyshop_contact_nonce' ); ?>
                                    <?php // Honeypot for bots; hidden from people and screen readers. ?>
                                    <div class="d-none" aria-hidden="true">
                                        <input type="text" name="website" tabindex="-1" autocomplete="off">
                                    </div>

                                    <?php toyshop_form_notice( 'contact' ); ?>

                                    <div class="container-fluid p-0 d-flex gap-5 justify-content-between mb-3">

                                        <input type="text" name="name" required class="w-50 form-control input-focus"
                                            placeholder="<?php esc_attr_e( 'Your Name', 'toyshop' ); ?>" aria-label="<?php esc_attr_e( 'Your Name', 'toyshop' ); ?>"
                                            autocomplete="name">
                                        <input type="tel" name="phone" class="form-control w-50 input-focus"
                                            placeholder="<?php esc_attr_e( 'Phone Number', 'toyshop' ); ?>" aria-label="<?php esc_attr_e( 'Phone Number', 'toyshop' ); ?>"
                                            autocomplete="tel">
                                    </div>

                                    <div class="container-fluid p-0 d-flex gap-5 justify-content-between mb-3">

                                        <input type="email" name="email" required class="w-50 form-control input-focus"
                                            placeholder="<?php esc_attr_e( 'Email Address', 'toyshop' ); ?>" aria-label="<?php esc_attr_e( 'Email Address', 'toyshop' ); ?>"
                                            autocomplete="email">
                                        <input type="text" name="subject" class="form-control w-50 input-focus"
                                            placeholder="<?php esc_attr_e( 'Subject', 'toyshop' ); ?>" aria-label="<?php esc_attr_e( 'Subject', 'toyshop' ); ?>">
                                    </div>

                                    <div class="input-group mb-4">

                                        <textarea name="message" required class="form-control" rows="5"
                                            aria-label="<?php esc_attr_e( 'Message', 'toyshop' ); ?>"
                                            placeholder="<?php esc_attr_e( 'Write your message here', 'toyshop' ); ?>"></textarea>
                                    </div>
                                    <button type="submit"
                                        class="slider-button border-0 text-white hover-bg-orange d-flex bg-custom-primary align-items-center ">
                                        <span class=" move-left"><?php esc_html_e( 'Send Message', 'toyshop' ); ?></span> <i
                                            class="fa-solid ms-2 move-right fa-arrow-right" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <div class="container-fluid p-0 mb-0" style="height:600px;">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1663021.956670074!2d138.45053070520137!3d35.502058701757804!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x605d1b87f02e57e7%3A0x2e01618b22571b89!2sTokyo%2C%20Japan!5e0!3m2!1sen!2slb!4v1757860129539!5m2!1sen!2slb"
            class="w-100 h-100" style="border:0;filter:grayscale(100%)" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>

    </div>

    <div class="container-fluid shop-dark-bg mt-0">
        <div class="max">
            <div class="row p-3">
                <div class="col-12 p-0 col-lg-6">
                    <div class="card p-0 envelope-card-bg mb-3">
                        <div class="row g-0">
                            <div class="col-md-5 col-12">
                                <div class="envelop_img_container flex-center h-100 position-relative">
                                    <img src="<?php echo toyshop_img( 'green_envelop.png' ); ?>"
                                        class="img-fluid envelop_img position-relative rounded-start w-50" alt="...">
                                    <div class="round-transparent position-absolute" style="top: 0;"></div>
                                </div>
                            </div>
                            <div class="col-md-7 col-12">
                                <h2 class="text-white">
                                    Subscribe our newsletter to get latest news.</h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12 flex-center flex-column" id="newsletter">
                    <?php toyshop_newsletter_form(); ?>
                </div>
            </div>
        </div>
    </div>
<?php
get_footer();
