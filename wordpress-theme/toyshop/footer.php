<?php
/**
 * Side cart, footer and closing tags. Ported from front-end/html/home.html.
 *
 * @package toyshop
 */

defined( 'ABSPATH' ) || exit;
?>
    </main>

    <?php if ( class_exists( 'WooCommerce' ) && ! is_cart() && ! is_checkout() ) : ?>
    <div class="p-2" id="shop_cart_canvas">

        <a data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
            <div class="card  text-light rounded-4 side-shopping-card hover-bg-orange">
                <div class="d-flex flex-column side-shopping-card-content">
                    <div class="mb-3"> <i class="fa-solid fa-basket-shopping fa-2xl "></i>
                    </div>
                    <div class="size h6 "><?php
                        $toyshop_count = toyshop_cart_count();
                        echo '<span class="toyshop-cart-items-label">' . esc_html( sprintf( _n( '%d item', '%d items', $toyshop_count, 'toyshop' ), $toyshop_count ) ) . '</span>';
                    ?></div>
                    <div class="rounded-4 items-bought size pill-bck"><?php toyshop_cart_total_html(); ?></div>
                </div>
            </div>
        </a>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasExample"
            aria-labelledby="offcanvasExampleLabel">
            <div class="offcanvas-header">
                <div class="offcanvas-title w-100 h5" id="offcanvasExampleLabel">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="icon-text icon-content-start">
                            <div class="shopping-counter"><?php toyshop_cart_count_html(); ?></div>
                            <span class="important-text"><?php esc_html_e( 'Shopping Cart', 'toyshop' ); ?></span>
                        </div>
                        <button type="button" data-bs-dismiss="offcanvas" class="border-0 rounded-3"
                            aria-label="<?php esc_attr_e( 'Close', 'toyshop' ); ?>"><i class="fa-solid fs-lg fa-xmark"></i></button>
                    </div>
                </div>
            </div>
            <div class="border"></div>
            <div class="offcanvas-body side-shop">
                <?php // WooCommerce refreshes .widget_shopping_cart_content after every AJAX add/remove. ?>
                <div class="widget_shopping_cart_content">
                    <?php woocommerce_mini_cart(); ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="bg-img-footer position-relative ">
        <img loading="lazy" src="<?php echo toyshop_img( 'cloud-removebg-preview.png' ); ?>" alt=""
            class="position-absolute footer-img-animation-1" data-footer="imgs">
        <img loading="lazy" src="<?php echo toyshop_img( 'cloud-removebg-preview.png' ); ?>" alt="" data-footer="imgs"
            class="position-absolute footer-img-animation-2">
        <div class="cloud-img-wrapper position-absolute " data-footer="imgs" data-clouds="cloud-1.2">
            <img loading="lazy" src="<?php echo toyshop_img( 'star-rmvbg.png' ); ?>" class="star-img" alt="">
        </div>

        <img loading="lazy" src="<?php echo toyshop_img( 'cloud-removebg-preview.png' ); ?>" alt="" class="position-absolute footer-img"
            data-footer="imgs" data-clouds="cloud-1">
        <img loading="lazy" src="<?php echo toyshop_img( 'cloud4-removebg-preview.png' ); ?>" alt="" class="position-absolute footer-img"
            data-footer="imgs" data-clouds="cloud-2">

        <img loading="lazy" src="<?php echo toyshop_img( 'red-good-ballon-removebg-preview.png' ); ?>" class="position-absolute " alt=""
            data-footer="imgs" data-balloons="red">
        <img loading="lazy" src="<?php echo toyshop_img( 'blue-good-ballon-removebg-preview.png' ); ?>" class="position-absolute " alt=""
            data-footer="imgs" data-balloons="blue">
        <img loading="lazy" src="<?php echo toyshop_img( 'green-ballon-removebg-preview.png' ); ?>" class="position-absolute " alt=""
            data-footer="imgs" data-balloons="green">

        <i class="fa-solid fa-star position-absolute left-top-star" data-footer="imgs" data-stars
            style="color: #63E6BE;"></i>
        <i class="fa-solid fa-star position-absolute bottom-middle-star" data-footer="imgs" data-stars
            style="color: #63E6BE;"></i>
        <i class="fa-solid fa-star position-absolute bottom-left-star" data-footer="imgs" style="color: #FFD43B;"></i>

        <div class="container mb-2">
            <div class="row row-cols-sm-1   row-cols-md-2 row-cols-lg-4">

                <div class="col">
                    <div class="mt-5 pt-5 ">

                        <ul class="list-group list-group-flush ">
                            <li class="list-group-item border-0" data-footer="lists">
                                <img loading="lazy" src="<?php echo toyshop_img( 'dark_logo.svg' ); ?>" alt="">
                            </li>

                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content hover-text-orange secondary-text">Lorem ipsum dolor<br>
                                    sit
                                    amet
                                    consectetur
                                    adipisicing
                                    elit.<br /> Quasi
                                    fug? Ut aut1em quae, <br />magnam nihil quos
                                    vero.
                                </div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="icon-text icon-content-start">
                                    <div class="round-footer round bg-white">
                                        <i class="fa-solid fa-location-dot fa-lg"></i>
                                    </div>
                                    <div class="secondary-text hover-info ">Lebanon-saida</div>
                                </div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="icon-text icon-content-start">
                                    <div class="round-footer round bg-white">
                                        <i class="fa-solid fa-phone-volume fa-lg"></i>
                                    </div>
                                    <div class="secondary-text hover-info">+1 202 555 0147</div>
                                </div>
                            </li>
                            <li class="list-group-item border-0 m-0" data-footer="lists">
                                <div class="icon-text icon-content-start">
                                    <div class="round-footer round bg-white">
                                        <i class="fa-regular fa-envelope fa-lg"></i>
                                    </div>
                                    <div class="secondary-text hover-info">hello@toyshop.example</div>
                                </div>
                            </li>
                            <li class="list-group-item border-0" data-footer="socials">
                                <div class="icon-text icon-content-start">
                                    <div class="round-footer-social round">
                                        <i class="fa-regular fa-envelope fa-lg"></i>
                                    </div>
                                    <div class="round-footer-social round">
                                        <i class="fa-brands fa-facebook-f"></i>
                                    </div>
                                    <div class="round-footer-social round">
                                        <i class="fa-brands fa-instagram"></i>
                                    </div>
                                    <div class="round-footer-social round">
                                        <i class="fa-brands fa-x-twitter"></i>
                                    </div>
                                    <div class="round-footer-social round">
                                        <i class="fa-brands fa-tiktok"></i>
                                    </div>

                                </div>
                            </li>
                        </ul>

                    </div>
                </div>
                <div class="col">
                    <div class="mt-5 pt-5">

                        <ul class="list-group list-group-flush  " data-foot="info">
                            <li class="list-group-item border-0" data-footer="lists">
                                <h6 class="fw-weight footer-title">Account</h6>
                            </li>
                            <div class="border-custom mb-3 ms-3"></div>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">Service offerings</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">How it works</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">pricing table</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">Service area</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">Service FAQs</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">My Orders</div>
                            </li>
                        </ul>

                    </div>
                </div>
                <div class="col">
                    <div class="mt-5 pt-5">

                        <ul class="list-group list-group-flush  " data-foot="info">
                            <li class="list-group-item border-0" data-footer="lists">
                                <h6 class="fw-weight footer-title">Services</h6>
                            </li>
                            <div class="border-custom mb-3 ms-3"></div>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">Service offerings</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">How it works</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">pricing table</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">Service area</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">Service FAQs</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">Contact Information
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col">
                    <div class="mt-5 pt-5">
                        <ul class="list-group list-group-flush  " data-foot="info">
                            <li class="list-group-item border-0" data-footer="lists">
                                <h6 class="fw-weight footer-title">Customer Support</h6>
                            </li>
                            <div class="border-custom mb-3 ms-3"></div>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">Service offerings</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">How it works</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">pricing table</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">Service area</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">Service FAQs</div>
                            </li>
                            <li class="list-group-item border-0" data-footer="lists">
                                <div class="footer-content secondary-text hover-text-orange">Privacy</div>
                            </li>
                        </ul>

                    </div>

                </div>











            </div>
        </div>
        <div data-footer="bottom-pic" data-footer="imgs" class="mt-2 clouds"></div>
    </div>

    <?php wp_footer(); ?>
</body>

</html>
