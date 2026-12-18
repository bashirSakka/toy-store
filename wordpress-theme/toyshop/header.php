<?php
/**
 * Site header: top bar, logo/search bar, main nav, mobile header and side menu.
 * Ported from front-end/html/home.html (front page) and contact_1.html (inner pages).
 *
 * @package toyshop
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <div id="ScrollUp">
        <span class="me-2">back to top</span>
        <div class="toTop round-50">

            <i class="fa-solid fa-arrow-up fa-xl" style="color: #ffffff;    background-color: var(--hover-color);"></i>
        </div>

    </div>


    <div class="default-header dark-green-theme container-fluid ">


        <div class="row  max  justify-content-center  align-items-center p-1 ">
            <div class="col-6 p-0">

                <div class="d-flex  align-items-center">

                    <div class="text-white me-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="header_icon">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                        </svg>

                        <span class="text-light">Get free home delivery (Order
                            More then $300)
                        </span>
                    </div>

                    <div class="text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="header_icon">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>

                        <span class="text-light">info@gmail.com</span>
                    </div>
                </div>

            </div>

            <div class="col-6 justify-content-end pe-0">
                <div class="icons-flex d-flex justify-content-end text-white">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="header_icon">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>

                        <span class="text-light">6391 Elgin St. Celina, Delaware 10299</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="header_icon">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>

                        <a href="<?php echo toyshop_url( 'account' ); ?>" class="text-light text-decoration-none"><?php echo is_user_logged_in() ? esc_html__( 'My Account', 'toyshop' ) : esc_html__( 'Login', 'toyshop' ); ?></a>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <?php if ( is_front_page() ) : ?>
    <div class="bg-custom-primary default-header container-fluid custom-w-bg">
        <div class="d-flex justify-content-start align-items-center max">

            <div class="flex-fill">
                <div class="d-flex justify-content-start">
                    <a href="<?php echo toyshop_url( 'home' ); ?>" class="custom-logo-link"><img loading="lazy" src="<?php echo toyshop_img( 'light_logo.svg' ); ?>" alt="<?php bloginfo( 'name' ); ?>"></a>

                </div>
            </div>

            <div class="flex-fill">
                <div class="phone flex-center bg-custom-primary">
                    <div class="phone-content text-white">

                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="phone_icon me-2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                        </svg>



                        <div class="mt-3 ">
                            <span class="rates text-white">24/7 support: </span>
                            <p>+1 202 555 0147</p>
                        </div>

                    </div>
                </div>

            </div>

            <div class="w-50">
                <div class="p-2 w-100 custom-color  ">


                    <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="input-field p-2 justify-content-between">
                        <input type="search" name="s" class="quantity-input" value="<?php echo esc_attr( get_search_query() ); ?>"
                            placeholder="<?php esc_attr_e( 'Type Your Products..', 'toyshop' ); ?>">
                        <input type="hidden" name="post_type" value="product">
                        <button type="submit" class="bg-input-field hover-bg-orange border-0" aria-label="<?php esc_attr_e( 'Search', 'toyshop' ); ?>"><i
                                class="fa-solid fa-magnifying-glass glass-bg"></i>
                        </button>
                    </form>

                </div>


            </div>

            <div class="flex-fill">

                <div class=" w-100">
                    <div class="icons-flex d-flex justify-content-end w-100 align-items-center">

                        <div class="round hover-bg-white  dark-green-theme  round-border-dark-green">

                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
                                class="bi bi-heart  text-white" viewBox="0 0 16 16">
                                <path
                                    d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15" />
                            </svg>
                        </div>
                        <div class="round hover-bg-white  dark-green-theme  round-border-dark-green position-relative toyshop-cart-toggle" role="button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasExample" aria-controls="offcanvasExample"
                            aria-label="<?php esc_attr_e( 'Open cart', 'toyshop' ); ?>"><svg
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" height="25" width="25" class=" text-white">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg><?php toyshop_cart_count_html(); ?>
                        </div>
                        <div class="round hover-bg-white  dark-green-theme  round-border-dark-green"><svg
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" height="25" width="25" class=" text-white">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                        </div>




                    </div>



                </div>
            </div>

        </div>
    </div>
    <?php else : ?>
    <div class="bg-white default-header container-fluid custom-w-bg">
        <div class="d-flex justify-content-between align-items-center max">

            <div class="flex-fill">
                <div class="d-flex justify-content-start">
                    <a href="<?php echo toyshop_url( 'home' ); ?>" class="custom-logo-link"><img loading="lazy" src="<?php echo toyshop_img( 'dark_logo.svg' ); ?>" alt="<?php bloginfo( 'name' ); ?>"></a>

                </div>
            </div>
            <div class="flex-fill">
                <div class="phone flex-center">
                    <div class="phone-content">
                        <div><i class="fa-solid fa-phone-volume" style="font-size:24px;color:var(--primary-color);"></i>
                        </div>

                        <div class="mt-3 ">
                            <span class="rates ">24/7 support: </span>
                            <p>+1 202 555 0147</p>
                        </div>

                    </div>
                </div>

            </div>

            <div class="w-50">
                <div class="p-2 w-100 custom-color  ">


                    <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="input-field p-2 justify-content-between">
                        <input type="search" name="s" class="quantity-input" value="<?php echo esc_attr( get_search_query() ); ?>"
                            placeholder="<?php esc_attr_e( 'Type Your Products..', 'toyshop' ); ?>">
                        <input type="hidden" name="post_type" value="product">
                        <button type="submit" class="bg-input-field hover-bg-orange border-0" aria-label="<?php esc_attr_e( 'Search', 'toyshop' ); ?>"><i
                                class="fa-solid fa-magnifying-glass glass-bg"></i>
                        </button>
                    </form>

                </div>

            </div>
            <div class="flex-fill">

                <div class=" w-100">
                    <div class="icons-flex d-flex justify-content-end w-100 align-items-center">

                        <div class="round hover-bg-white  dark-green-theme  round-border-dark-green">

                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
                                class="bi bi-heart  text-white" viewBox="0 0 16 16">
                                <path
                                    d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15" />
                            </svg>
                        </div>
                        <div class="round hover-bg-white  dark-green-theme  round-border-dark-green position-relative toyshop-cart-toggle" role="button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasExample" aria-controls="offcanvasExample"
                            aria-label="<?php esc_attr_e( 'Open cart', 'toyshop' ); ?>"><svg
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" height="25" width="25" class=" text-white">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg><?php toyshop_cart_count_html(); ?>
                        </div>
                        <div class="round hover-bg-white  dark-green-theme  round-border-dark-green"><svg
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" height="25" width="25" class=" text-white">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                        </div>




                    </div>



                </div>
            </div>

        </div>
    </div>
    <?php endif; ?>
    <div class="container-fluid bg-white  default-header custom-w-bg mb-5" id="fixed">
        <div class="d-flex  max justify-content-between align-items-center ">
            <?php if ( ! is_front_page() ) : ?>
            <div class="drop-category">
                <div class="dropdown-category d-flex align-items-center justify-content-center">

                    <div class="dropbtn-category"><svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"
                            viewBox="0 0 30 30" class="icons">
                            <rect class="bar" y="6" width="30" height="2" rx="3" fill="white" />
                            <!-- Top bar -->
                            <rect class="bar" y="12" width="22" height="2" rx="3" fill="white" />
                            <!-- Middle bar -->
                            <rect class="bar" y="18" width="16" height="2" rx="3" fill="white" />
                            <!-- Bottom bar -->
                        </svg></span>
                        <span class="category">All Categories</span><span class="down arrow-category"></span>
                    </div>

                    <div class="dropdown-content-category">
                        <?php
                        $toyshop_cats = taxonomy_exists( 'product_cat' ) ? get_terms(
                            array(
                                'taxonomy'   => 'product_cat',
                                'hide_empty' => true,
                                'parent'     => 0,
                                'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
                            )
                        ) : array();
                        if ( ! is_wp_error( $toyshop_cats ) ) :
                            foreach ( $toyshop_cats as $toyshop_cat ) :
                                $toyshop_thumb = get_term_meta( $toyshop_cat->term_id, 'thumbnail_id', true );
                                ?>
                        <a href="<?php echo esc_url( get_term_link( $toyshop_cat ) ); ?>" class="hover-text-primary ">
                            <div class="icon-text icon-content-start">
                                <?php if ( $toyshop_thumb ) : ?>
                                    <?php echo wp_get_attachment_image( $toyshop_thumb, array( 32, 32 ) ); ?>
                                <?php else : ?>
                                    <img src="<?php echo toyshop_img( 'teddy-bear_542569.png' ); ?>" alt="">
                                <?php endif; ?>
                                <span class="effects ps-2"><?php echo esc_html( $toyshop_cat->name ); ?></span>
                            </div>
                        </a>
                                <?php
                            endforeach;
                        endif;
                        ?>
                    </div>

                </div>

            </div>
            <?php endif; ?>

            <div class="d-flex align-items-center justify-content-center">
                <div class="dropdown-menu-1 flex-center">
                    <a href="<?php echo toyshop_url( 'home' ); ?>" class="dropbtn-menu flex-center nav-title">
                        Home
                    </a>

                </div>
                <div class="dropdown-menu-1 flex-center d-flex">
                    <a href="<?php echo toyshop_url( 'shop' ); ?>" class="dropbtn-menu nav-title">
                        Shop
                    </a>
                    <div class="dropdown-content-menu d-flex custom-drp-w-shop list-effect">
                        <div class="row flex-fill">
                            <div class="col">
                                <div class="custom-color  ps-3 pb-4">Column 01</div>

                                <ul class="list-group list-group-flush custom-list-w ">
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Section
                                        Title
                                    </li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Title
                                        with Text</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Hero
                                        Banner</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Info
                                        Box</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Button
                                    </li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Video
                                    </li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        RT
                                        Image</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Contact
                                        Info</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Countdown</li>

                                </ul>
                            </div>
                            <div class="col  ">
                                <div class="custom-color  ps-3 pb-4">Column 02</div>
                                <ul class="list-group list-group-flush custom-list-w">
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Banner
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Logo
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Testimonials</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Post
                                        Grid</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Post
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Team
                                        Grid</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Team
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Marquee Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Opening
                                        Hours</li>

                                </ul>
                            </div>
                            <div class="col  ">
                                <div class="custom-color  ps-3 pb-4">Column 03</div>
                                <ul class="list-group list-group-flush custom-list-w">
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Banner
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Logo
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Testimonials</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Post
                                        Grid</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Post
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Team
                                        Grid</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Team
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Marquee Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Opening
                                        Hours</li>

                                </ul>
                            </div>

                            <div class="col ">
                                <div class="custom-color  ps-3 pb-4">Column 04</div>
                                <ul class="list-group list-group-flush custom-list-w">
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Banner
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Logo
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Testimonials</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Post
                                        Grid</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Post
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Team
                                        Grid</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Team
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Marquee Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Opening
                                        Hours</li>

                                </ul>
                            </div>

                            <div class="col ">
                                <div class="custom-color  ps-3 pb-4">Column 02</div>
                                <ul class="list-group list-group-flush custom-list-w">
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Banner
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Logo
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Testimonials</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Post
                                        Grid</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Post
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Team
                                        Grid</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Team
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Marquee Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Opening
                                        Hours</li>

                                </ul>

                            </div>
                            <div class="col ">
                                <div class="custom-color  ps-3 pb-4">Column 02</div>
                                <ul class="list-group list-group-flush custom-list-w">
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Banner
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Logo
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Testimonials</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Post
                                        Grid</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Post
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Team
                                        Grid</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Team
                                        Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Marquee Slider</li>
                                    <li class="list-group-item list-no-border effect-menu w-100 custom-color ">
                                        Opening
                                        Hours</li>

                                </ul>
                            </div>

                        </div>

                    </div>

                </div>




                <div class="dropdown-menu-1 flex-center">
                    <a href="<?php echo toyshop_url( 'contact' ); ?>" class="dropbtn-menu nav-title">
                        Contact Us
                    </a>

                </div>

            </div>
            <div class="p2 pt-2">
                <div class="container flames-bg  pill-round flex-center d-flex ">
                    <div class="content-deal">
                        <span>
                            <img src="<?php echo toyshop_img( 'flames-removebg-preview.png' ); ?>" class="flames_img" alt="">
                        </span>
                        <span class="hover text-danger">Super Deals Product</span>
                    </div>
                </div>
            </div>






        </div>

    </div>


    <div class="sticky-top bg-body">
        <div class="container-fluid p-2 border new-header-container">
            <div class="new-header p-0 ">
                <a href="<?php echo toyshop_url( 'home' ); ?>" class="custom-logo-link"><img loading="lazy" src="<?php echo toyshop_img( 'dark_logo.svg' ); ?>" alt="<?php bloginfo( 'name' ); ?>"></a>

                <div class="navigation-buttons">
                    <div class="icons-flex">
                        <div class="round menu-btn  round-border-default " id="burger-menu">

                            <span id="first_burger_line" class="first"></span>
                            <span id="second_burger_line" class="second"></span>
                            <span id="third_burger_line" class=" third"></span>
                        </div>
                        <div class="round reappear hover-text-primary round-border-default">

                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
                                class="bi bi-heart reappear-target" viewBox="0 0 16 16">
                                <path
                                    d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15" />
                            </svg>
                        </div>
                        <div class="round reappear hover-text-primary round-border-default position-relative toyshop-cart-toggle" role="button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasExample" aria-controls="offcanvasExample"
                            aria-label="<?php esc_attr_e( 'Open cart', 'toyshop' ); ?>"><svg
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" height="25" width="25">
                                <path stroke-linecap="round" stroke-linejoin="round" class="reappear-target "
                                    d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg><?php toyshop_cart_count_html(); ?>
                        </div>
                        <div class="round reappear hover-text-primary round-border-default"><svg
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" height="25" width="25">
                                <path stroke-linecap="round" class="reappear-target " stroke-linejoin="round"
                                    d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class=" position-fixed burger-side-menu">
        <div class="container-fluid mt-5 p-0">

            <ul class="container-fluid side-menu-title d-none p-0 ">
                <li class="d-flex align-items-center justify-content-between">
                    <a href="<?php echo toyshop_url( 'home' ); ?>">
                        <p class="important-text">Home</p>
                    </a>
                    <i class="fa-solid fa-lg  side_drop_down shop-primary-text fa-circle-plus"></i>

                </li>
                <ul class="container-fluid side_drop_menu ">
                    <li>
                        <p class="ms-3"> <a href="<?php echo toyshop_url( 'home' ); ?>">home</a></p>
                    </li>
                </ul>



            </ul>
            <ul class="container-fluid side-menu-title d-none p-0 ">
                <li class="d-flex align-items-center justify-content-between">
                    <a href="<?php echo toyshop_url( 'shop' ); ?>">
                        <p class="important-text">shop</p>
                    </a><i class="fa-solid fa-lg  side_drop_down shop-primary-text fa-circle-plus"></i>

                </li>
                <ul class="container-fluid d-block side_drop_menu ">
                    <li>
                        <p class="ms-3"> <a href="<?php echo toyshop_url( 'cart' ); ?>">cart</a></p>
                    </li>
                    <li>
                        <p class="ms-3"><a href="<?php echo toyshop_url( 'shop' ); ?>">shop</a></p>
                    </li>
                    <li>
                        <p class="ms-3"><a href="<?php echo toyshop_url( 'checkout' ); ?>">checkout</a></p>
                    </li>
                </ul>



            </ul>
            <ul class="container-fluid side-menu-title d-none p-0 ">
                <li class="d-flex align-items-center justify-content-between">
                    <a href="<?php echo toyshop_url( 'contact' ); ?>">
                        <p class="important-text">contact</p>
                    </a><i class="fa-solid fa-lg  side_drop_down shop-primary-text fa-circle-plus"></i>

                </li>
                <ul class="container-fluid side_drop_menu ">
                    <li>

                        <p class="ms-3"><a href="<?php echo toyshop_url( 'contact' ); ?>">contact</a></p>
                    </li>

                </ul>



            </ul>


        </div>

    </div>

    <main id="site-content">
