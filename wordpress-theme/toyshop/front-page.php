<?php
/**
 * Front page. Ported from front-end/html/home.html.
 * Product sections are still static; they move to WooCommerce queries in a later step.
 *
 * @package toyshop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
    <div class="container-fluid bg-white">
        <div class="max">

            <div class="container-fluid">

                <div id="carouselExampleControls" class="carousel slide mb-5" data-bs-ride="false">
                    <div class="carousel-inner">

                        <div
                            class="carousel-item border-radius-12  active border-radius-18 position-relative bg-custom-orange">
                            <div class="row h-100 row-cols-1 row-cols-xl-2  justify-content-center  align-items-center">
                                <div class="col carousel-col-txt  d-flex justify-content-start align-items-center">
                                    <div class="slider-content  container-fluid">
                                        <div class="container-fluid pb-0 ">
                                            <div class="container-fluid">
                                                <div class="free-subtitle">
                                                    Free Delivery on Orders Over 20$
                                                </div>
                                            </div>
                                            <div class="container-fluid">
                                                <div class=" slider-title">
                                                    Find The Best Toys For Your Kids
                                                </div>
                                            </div>
                                            <div class="container-fluid">
                                                <div class=" about-slider">Business hen an unknown printer took a galley
                                                    of
                                                    type
                                                    and
                                                    scrambled make
                                                    wype specimenIt has survived not only.</div>
                                            </div>
                                        </div>
                                        <div class="container-fluid">
                                            <div class="slider-button btn-effect d-flex  align-items-center">
                                                <span class="move-left"> Shop Now</span> <i
                                                    class="fa-solid ms-2 move-right fa-arrow-right"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col carousel-col-pic flex-center">

                                    <div class="carousel_img_bg position-relative flex-center">
                                        <img loading="lazy" src="<?php echo toyshop_img( 'carousel_kid-removebg-preview.png' ); ?> "
                                            alt="">
                                        <div class="position-absolute top-right-Star_bg">
                                            <i class="fa-solid fa-star top-right-star_carousel"></i>
                                        </div>
                                        <div class="position-absolute top-left-Star_bg">
                                            <i class="fa-solid fa-star top-left-star_carousel"></i>
                                        </div>
                                        <div class="position-absolute bottom-left-Star_bg">
                                            <i class="fa-solid fa-star bottom-left-star_carousel"></i>
                                        </div>
                                        <div class="position-absolute helicopter"><img loading="lazy"
                                                src="<?php echo toyshop_img( 'helicpoter-removebg-preview.webp' ); ?>"
                                                class="carousel-animation" alt=""></div>
                                        <div loading="lazy" class="position-absolute rocket"><img
                                                src="<?php echo toyshop_img( 'tlted_rocket.png' ); ?>" class="carousel-animation" alt="">
                                        </div>



                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="carousel-item border-radius-12 border-radius-18 position-relative bg-custom-orange">
                            <div class="row row-cols-1 row-cols-xl-2 justify-content-center align-items-center">
                                <div class="col d-flex justify-content-start align-items-center">
                                    <div class="slider-content container">
                                        <div class="container">
                                            <div class="free-subtitle">
                                                Free Delivery on Orders Over 20$
                                            </div>
                                        </div>
                                        <div class="container">
                                            <div class=" slider-title">
                                                Find The Best Toys For Your Kids
                                            </div>
                                        </div>
                                        <div class="container">
                                            <div class=" about-slider">Business hen an unknown printer took a galley of
                                                type
                                                and
                                                scrambled make
                                                wype specimenIt has survived not only.</div>
                                        </div>
                                        <div class="container ">
                                            <div class="slider-button d-flex  align-items-center">
                                                <span class="move-left"> Shop Now</span> <i
                                                    class="fa-solid ms-2 move-right fa-arrow-right"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col d-flex justify-content-center">
                                    <img src="<?php echo toyshop_img( 'venom-removebg-preview.png' ); ?>" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item border-radius-12 border-radius-18 position-relative bg-custom-orange">
                            <div class="row row-cols-1 row-cols-xl-2  justify-content-center  align-items-center">
                                <div class="col d-flex justify-content-start align-items-center">
                                    <div class="slider-content container">
                                        <div class="container">
                                            <div class="free-subtitle">
                                                Free Delivery on Orders Over 20$
                                            </div>
                                        </div>
                                        <div class="container">
                                            <div class=" slider-title">
                                                Find The Best Toys For Your Kids
                                            </div>
                                        </div>
                                        <div class="container">
                                            <div class=" about-slider">Business hen an unknown printer took a galley of
                                                type
                                                and
                                                scrambled make
                                                wype specimenIt has survived not only.</div>
                                        </div>
                                        <div class="container ">
                                            <div class="slider-button d-flex  align-items-center">
                                                <span class="move-left"> Shop Now</span> <i
                                                    class="fa-solid ms-2 move-right fa-arrow-right"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col d-flex justify-content-center">
                                    <img src="<?php echo toyshop_img( 'sailor-removebg-preview.png' ); ?>" alt="">
                                </div>
                            </div>
                        </div>

                    </div>
                    <button class="round-carousel prev-carousel  btn-shadow" data-display="btn-none" type="button"
                        data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                        <i class="fa-solid fa-arrow-left-long right-arrow-slide hover-text-orange"></i>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class=" round-carousel next-carousel btn-shadow" data-display="btn-none" type="button"
                        data-bs-target="#carouselExampleControls" data-bs-slide="next">
                        <i class="fa-solid fa-arrow-right-long left-arrow-slide hover-text-orange"
                            aria-hidden="true"></i>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
            <div class="container-fluid w-100 mb-3">
                <div class="row g-3 " data-item="info">



                    <div class="col-xl-3 col-12 col-lg-6   flex-center">
                        <div class="beige-theme w-100 h-100 rounded-3 p-3 item-info">
                            <div class="row g-0 w-100 p-2 ps-0">
                                <div class="col-3 flex-center">
                                    <div class="round-60 bg-white"><svg xmlns="http://www.w3.org/2000/svg" width="36"
                                            height="36" class="-target" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M18 35.297a16.683 16.683 0 01-10.396-3.654 16.653 16.653 0 01-5.737-8.974H.424a.422.422 0 01-.311-.706l3.034-3.325a.422.422 0 01.623 0l3.035 3.325a.423.423 0 01-.312.706H5.278c1.725 5.526 6.88 9.34 12.722 9.34 6.029 0 11.323-4.06 12.876-9.87a.421.421 0 01.407-.313H33.8a.422.422 0 01.412.514 16.642 16.642 0 01-5.815 9.302A16.68 16.68 0 0118 35.297zm14.541-17.798a.424.424 0 01-.311-.137l-3.034-3.325a.42.42 0 01.08-.638.422.422 0 01.231-.068h1.215C28.998 7.804 23.843 3.99 18 3.99c-6.029 0-11.323 4.06-12.876 9.87a.423.423 0 01-.407.313H2.2a.424.424 0 01-.412-.514 16.644 16.644 0 015.815-9.303A16.683 16.683 0 0118 .703c3.764 0 7.456 1.298 10.396 3.654a16.65 16.65 0 015.737 8.974h1.443a.421.421 0 01.312.706l-3.035 3.325a.42.42 0 01-.312.137z"
                                                fill="#FFD8AA"></path>
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M18 27.738h-.009c-1.721-.012-3.393-.04-3.864-.048-2.288-.04-3.174-1.211-3.515-2.187-.484-1.387-.223-3.348.737-5.519.87-1.971 2.197-3.814 3.55-4.929a.372.372 0 01.523.05c.103.127 3.686.22 5.081.319a.37.37 0 01.327-.451c.098-.01.196.02.272.082 1.352 1.116 2.68 2.958 3.55 4.93.959 2.171 1.22 4.13.736 5.518-.341.976-1.227 2.147-3.514 2.187-.973.017-2.5.038-3.871.048H18zm-2.626-14.474a.37.37 0 01-.358-.275l-1.142-4.26a.37.37 0 01.359-.468c.443 0 .813.293 1.172.574.247.195.527.415.711.415.186 0 .466-.22.713-.415.358-.281.729-.573 1.171-.573.443 0 .814.292 1.172.573.246.195.526.415.712.415.185 0 .465-.22.712-.415.359-.281.729-.573 1.171-.573a.37.37 0 01.36.467l-1.142 4.26a.371.371 0 01-.455.262c-.198-.053-.316.414-.262.216l.073-.276H15.66l.074.276c.053.198-.064-.269-.263-.216a.35.35 0 01-.096.013z"
                                                fill="#F88E0F"></path>
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M20.94 15.713h-5.88c-.88 0-1.596-.716-1.596-1.596 0-.88.716-1.596 1.596-1.596h5.88c.88 0 1.596.716 1.596 1.596 0 .88-.717 1.596-1.596 1.596z"
                                                fill="#001430"></path>
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M18 24.524c-1.208 0-2.19-.794-2.19-1.77a.372.372 0 01.742 0c0 .557.663 1.028 1.448 1.028.785 0 1.448-.47 1.448-1.028s-.663-1.028-1.448-1.028c-1.208 0-2.19-.795-2.19-1.771 0-.976.982-1.77 2.19-1.77s2.191.794 2.191 1.77a.371.371 0 01-.742 0c0-.557-.664-1.028-1.449-1.028s-1.448.47-1.448 1.028c0 .557.663 1.028 1.448 1.028 1.208 0 2.191.794 2.191 1.77 0 .977-.983 1.771-2.191 1.771z"
                                                fill="#fff"></path>
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M18 25.365a.371.371 0 01-.371-.372v-7.278a.37.37 0 11.742 0v7.278a.372.372 0 01-.371.372z"
                                                fill="#fff"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="col-9  p-1 ">
                                    <div class="card-body  ">
                                        <h2 class="rt-title">Money Return</h2>
                                        <div class="rt-text">Back guarantee under 7 days</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-12 col-lg-6   flex-center">
                        <div class="violet-theme w-100 h-100 rounded-3 p-3 item-info ">
                            <div class="row g-0 w-100 w-100 p-2 ps-0">
                                <div class="col-3 flex-center">
                                    <div class="round-60 bg-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="36" fill="none"
                                            class="-target">
                                            <path
                                                d="M10.084 20.784A.288.288 0 019.8 20.5v-1.605a.285.285 0 01.57 0V20.5a.288.288 0 01-.285.284zm6.966 3.188a.288.288 0 00-.285.285v1.604a.285.285 0 00.57 0v-1.605a.288.288 0 00-.285-.284zm10.408-1.106a13.495 13.495 0 01-14.382 12.54A13.5 13.5 0 012.103 15.564c.647-1.17 1.126-3.559.753-4.77a1.055 1.055 0 011.353-1.307 5.614 5.614 0 012.342 1.603c.586-1.151 1.234-2.072 1.83-2.919 1.43-2.032 2.294-3.258 1.376-6.245a1.055 1.055 0 011.346-1.31c4.764 1.61 7.812 4.934 9.301 10.153a9.941 9.941 0 00.09-2.248 1.055 1.055 0 011.904-.687c1.69 2.313 2.988 4.712 3.858 7.132.971 2.705 1.375 5.362 1.202 7.899zm-17.374.028a2.396 2.396 0 002.394-2.394v-1.605a2.394 2.394 0 10-4.788 0V20.5a2.397 2.397 0 002.394 2.394zm7.81-4.64a1.055 1.055 0 00-1.703-1.245L9.24 26.5a1.055 1.055 0 001.702 1.246l6.95-9.492zm1.55 6.003a2.394 2.394 0 10-4.788 0v1.604a2.394 2.394 0 004.788 0v-1.604z"
                                                fill="#F88E0F"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="col-9  p-1">
                                    <div class="card-body ">
                                        <h2 class="rt-title">Money Return</h2>
                                        <div class="rt-text">Back guarantee under 7 days</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-12 col-lg-6   flex-center">
                        <div class="green-theme w-100 h-100 rounded-3 p-3 item-info ">
                            <div class="row g-0 w-100 w-100 p-2 ps-0">
                                <div class="col-3 flex-center">
                                    <div class="round-60 bg-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="24" fill="none"
                                            class="-target">
                                            <path
                                                d="M10.5 4.625c0-.678-.55-1.23-1.23-1.23H1.897a1.23 1.23 0 000 2.46H9.27a1.23 1.23 0 001.229-1.23zM9.27 8.313H4.355a1.23 1.23 0 000 2.458h4.917a1.23 1.23 0 000-2.458zm0 4.916A.813a1.23 1.23 0 000 2.459h2.459a1.23 1.23 0 000-2.459z"
                                                fill="#F88E0F"></path>
                                            <path
                                                d="M39.825 12.597l-3.687-6.145a1.226 1.226 0 00-1.055-.598H26.48a1.23 1.23 0 00-1.229 1.23v12.291c0 .678.55 1.23 1.23 1.23h12.29c.68 0 1.23-.552 1.23-1.23v-6.146c0-.223-.06-.442-.175-.632z"
                                                fill="#00BBAE"></path>
                                            <path d="M30.166 8.313h4.221l2.95 4.916h-7.17V8.313z" fill="#FAFAFA"></path>
                                            <path
                                                d="M26.479.938H9.27c-.679 0-1.23.55-1.23 1.229v17.208c0 .678.551 1.23 1.23 1.23h18.437V2.166c0-.679-.55-1.23-1.23-1.23z"
                                                fill="#F88E0F"></path>
                                            <path d="M33.854 21.833a2.458 2.458 0 100-4.916 2.458 2.458 0 000 4.916z"
                                                fill="#FAFAFA">
                                            </path>
                                            <path
                                                d="M33.854 23.062a3.692 3.692 0 01-3.688-3.687 3.692 3.692 0 013.688-3.688 3.692 3.692 0 013.687 3.688 3.692 3.692 0 01-3.687 3.687zm0-4.916c-.676 0-1.23.553-1.23 1.229s.554 1.23 1.23 1.23c.676 0 1.229-.554 1.229-1.23 0-.676-.553-1.23-1.23-1.23z"
                                                fill="#001430"></path>
                                            <path d="M27.708 20.604H9.271a1.23 1.23 0 01-1.23-1.23v-3.687h19.667v4.917z"
                                                fill="#00BBAE">
                                            </path>
                                            <path d="M16.646 21.833a2.458 2.458 0 100-4.916 2.458 2.458 0 000 4.916z"
                                                fill="#FAFAFA">
                                            </path>
                                            <path
                                                d="M16.646 23.062a3.692 3.692 0 01-3.688-3.687 3.692 3.692 0 013.688-3.688 3.692 3.692 0 013.687 3.688 3.692 3.692 0 01-3.687 3.687zm0-4.916c-.679 0-1.23.553-1.23 1.229s.551 1.23 1.23 1.23c.678 0 1.229-.554 1.229-1.23 0-.676-.55-1.23-1.23-1.23z"
                                                fill="#001430"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="col-9 flex-center p-1">
                                    <div class="card-body ">
                                        <h2 class="rt-title">Money Return</h2>
                                        <div class="rt-text">Back guarantee under 7 days</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-12 col-lg-6   flex-center">
                        <div class="red-theme w-100 h-100 rounded-3 p-3 item-info ">
                            <div class="row g-0 w-100 w-100 p-2 ps-0">
                                <div class="col-3 flex-center">
                                    <div class="round-60 bg-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="-target" width="31" height="30"
                                            fill="none">
                                            <path
                                                d="M21.667 3.894c-.012.016-.544.93-.544.93a.565.565 0 10.978.564s.525-.916.533-.934a10.114 10.114 0 00-.967-.56zm3.523 13.028a.566.566 0 00-.841.415.566.566 0 00.277.563s.918.523.937.531c.204-.31.39-.633.558-.965-.016-.013-.93-.544-.93-.544zm2.006-4.573a135.74 135.74 0 00-1.08-.007.565.565 0 000 1.129s1.059-.004 1.08-.007a9.96 9.96 0 000-1.115zM24.91 8.968a.563.563 0 00.282-.076s.913-.532.93-.544a10.094 10.094 0 00-.56-.967c-.018.008-.935.533-.935.533a.565.565 0 00.282 1.054zm-7.803-6.166a9.45 9.45 0 00-.558.017c-.002.021-.006 1.08-.006 1.08a.564.564 0 101.129 0s-.004-1.06-.007-1.08a10.332 10.332 0 00-.558-.017zm-4.56 1.091c-.332.169-.654.356-.966.56.008.018.533.935.533.935a.564.564 0 10.978-.564s-.532-.914-.545-.93z"
                                                fill="#F88E0F"></path>
                                            <path
                                                d="M18.934 30a5.077 5.077 0 01-2.45-.647 41.682 41.682 0 01-9.115-7.011A39.046 39.046 0 01.622 13.53c-1.036-1.905-.759-4.158.69-5.608L3.14 6.095a1.82 1.82 0 012.64.184l3.722 4.392a1.772 1.772 0 01-.041 2.414l-1.953 1.953a.461.461 0 00-.038.586c2.17 3.198 5.083 5.438 7.144 6.754a.46.46 0 00.568-.045l1.764-1.764a1.794 1.794 0 012.414-.04l4.392 3.721a1.82 1.82 0 01.185 2.64C22.48 28.346 21.174 30 18.934 30z"
                                                fill="#00BBAE"></path>
                                            <path
                                                d="M21.996 14.503a.528.528 0 01-.323-.198.608.608 0 01-.029-.473l.258-1.216h-1.264l-.305 1.456c-.065.31-.247.401-.558.406a1.18 1.18 0 01-.339-.028c-.282-.079-.316-.317-.263-.57l.734-3.5a.596.596 0 01.1-.262c.192-.234.868-.223 1.033.043.062.14.07.3.02.445l-.206.976h1.263l.243-1.165a.469.469 0 01.508-.441c.197-.036.4.003.57.108a.54.54 0 01.082.528l-.713 3.412a.637.637 0 01-.138.33.762.762 0 01-.673.149zm-8.375-1.574c.256-.238.444-.426.56-.56.288-.305.457-.704.477-1.123a1.222 1.222 0 00-.383-.922 1.44 1.44 0 00-1.029-.361 1.516 1.516 0 00-.896.272 1.557 1.557 0 00-.485.764.395.395 0 00.31.536c.126.027.253.044.381.053a.395.395 0 00.377-.276c.057-.17.118-.374.333-.374a.246.246 0 01.19.078.408.408 0 01.02.446 3.19 3.19 0 01-.767.854c-.374.356-.636.618-.778.78a2.57 2.57 0 00-.416.635.565.565 0 00-.01.586.398.398 0 00.317.155h2.043a.401.401 0 00.39-.318l.059-.282a.399.399 0 00-.391-.48h-.787c.085-.088.248-.243.485-.463zm4.367-2.802a.397.397 0 01.081.334l-.447 2.135h.014a.403.403 0 01.39.48l-.048.23a.4.4 0 01-.39.318h-.18l-.113.53a.402.402 0 01-.391.317h-.294a.404.404 0 01-.39-.48l.077-.366h-1.14a.399.399 0 01-.39-.485c.012-.188.069-.37.166-.532l2.129-2.488a.4.4 0 01.303-.14h.314a.398.398 0 01.31.147zm-1.233 1.678l-.734.867h.554l.18-.867z"
                                                fill="#001430"></path>
                                            <path
                                                d="M25.696 22.436a.283.283 0 01-.2-.08l-1.681-1.682a.287.287 0 01.009-.408A9.961 9.961 0 0016.88 2.943a9.963 9.963 0 00-7.132 3.249.285.285 0 01-.408.01L7.658 4.517a.282.282 0 01-.007-.391 12.904 12.904 0 1118.237 18.237.282.282 0 01-.192.072z"
                                                fill="#F88E0F"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="col-9 flex-center p-1">
                                    <div class="card-body ">
                                        <h2 class="rt-title">Money Return</h2>
                                        <div class="rt-text">Back guarantee under 7 days</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>





                </div>
            </div>
            <div class="umbrella"></div>
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="col p-3">

                        <h2>Trending Toy</h2>

                    </div>
                    <div class="col d-flex align-items-center justify-content-end" id="colItems">
                        <ul id="filter-items" class="d-flex">
                            <li data-filter="centering" data-pType="allItems">All Items</li>
                            <li data-filter="centering" data-pType="inToys">Indoor Toys</li>
                            <li data-filter="centering" data-pType="eduToys">Educational Toys</li>
                            <li data-filter="centering" data-pType="dolls">Dolls</li>
                            <li data-display="btn-none">
                                <div class="round d-flex align-content-center rt-arrow swipe-arrow">
                                    <i class="fa-solid fa-arrow-left-long"></i>
                                    <span class="visually-hidden">Previous</span>
                                </div>
                            </li>
                            <li data-display="btn-none">
                                <div class="round d-flex align-content-center  lt-arrow swipe-arrow">
                                    <i class="fa-solid fa-arrow-right-long "></i>
                                    <span class="visually-hidden">Next</span>
                                </div>
                            </li>
                        </ul>


                    </div>

                </div>
                <div class="container-fluid ">
                    <div class="swiper-filter swiper mySwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide inToys">

                                <div class="card h-100 p-0" data-filter="products" id="shop-hover"
                                    data-hover="img_toggle">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img loading="lazy" src="<?php echo toyshop_img( 'larger-slide.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1 hover-text-primary ">
                                            Marvel: spider-man
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>

                            </div>
                            <div class="swiper-slide inToys" data-filter="products">
                                <a href="<?php echo toyshop_url( 'shop' ); ?>">
                                    <div class="card h-100 p-0 " id="shop-hover">
                                        <ul class="p-0 position-absolute" data-filter="pop-up">
                                            <div class="card-pop-column ">
                                                <li class="round filter-round icon eye ">
                                                    <div class="icon-tooltip-col">
                                                        View
                                                    </div>
                                                    <div class="round-pop  hover-icon-primary"><i
                                                            class="far fa-heart fa-lg "></i></div>

                                                </li>
                                                <li class="round filter-round icon eye " data-filter="compare"
                                                    style="transform: translateY(10px); opacity: 0;">
                                                    <div class="icon-tooltip-col">
                                                        View
                                                    </div>
                                                    <div class="round-pop hover-icon-primary"><i
                                                            class="fa-solid fa-code-compare fa-lg "></i></div>

                                                </li>
                                                <li class="round filter-round icon eye " data-filter="eye"
                                                    style="transform: translateY(10px); opacity: 0;">
                                                    <div class="icon-tooltip-col">
                                                        View
                                                    </div>
                                                    <div class="round-pop hover-icon-primary"><i
                                                            class="fa-regular fa-eye fa-sm"></i></div>

                                                </li>




                                            </div>
                                        </ul>

                                        <div class="container-fluid p-0 flex-center h-100">
                                            <div class="w-100 h-100 flex-center">
                                                <img loading="lazy" src="<?php echo toyshop_img( 'guitar-music-removebg-preview.png' ); ?>"
                                                    class="card-img-top  card-img-scaling-hover " alt="...">
                                            </div>
                                        </div>

                                        <div class="card-body  bg-white position-relative"
                                            style="transform: translateY(0px);">

                                            <h5 class="card-title ">
                                                <p class="rates m-0 mb-2">outdoor</p>
                                            </h5>

                                            <a class="card-text mb-1 hover-text-primary">
                                                Trampoline: where joy is immersive
                                            </a>
                                            <p class="d-flex align-items-center mb-1">

                                                <span>
                                                    <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                                </span>
                                                <span>
                                                    <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                                </span>
                                                <span>
                                                    <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                                <span>
                                                    <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                                <span>
                                                    <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                                <span>
                                                    (5)
                                                </span>
                                            </p>
                                            <h3 class="color mb-0" data-product="price">25.00$</h3>
                                        </div>

                                        <div class="filter-button card-btn mt-0 w-100 text-center"
                                            id="filter-transition" type="button" style="bottom: -44px; opacity: 0;">
                                            <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                            pre-order
                                        </div>

                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0 " id="shop-hover" data-hover="img_toggle">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img loading="lazy" src="<?php echo toyshop_img( 'kitchen-toys-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0 " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img loading="lazy" src="<?php echo toyshop_img( 's-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="swiper-slide dolls" data-filter="products">
                                <div class="card h-100 p-0 " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img loading="lazy" src="<?php echo toyshop_img( 'doll-dog-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="swiper-slide dolls " data-filter="products">
                                <div class="card h-100 p-0 " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img loading="lazy" src="<?php echo toyshop_img( 'teady-bear-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="swiper-slide eduToys" data-filter="products">
                                <div class="card h-100 p-0 " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img loading="lazy" src="<?php echo toyshop_img( 'edu-smath-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="swiper-slide eduToys" data-filter="products">
                                <div class="card h-100 p-0 " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img loading="lazy" src="<?php echo toyshop_img( 'edu-problemsolving-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0 " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img loading="lazy" src="<?php echo toyshop_img( 'blue-electric_car-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="swiper-slide eduToys" data-filter="products">
                                <div class="card h-100 p-0 " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img loading="lazy" src="<?php echo toyshop_img( 'orange_robot-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="swiper-slide eduToys" data-filter="products">
                                <div class="card h-100 p-0 " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img loading="lazy" src="<?php echo toyshop_img( 'edu-board-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>


        </div>
    </div>
    <div class="container-fluid mt-5   bg-custom-primary">

        <div class=" max position-relative  stacked-centering h-100">
            <div class="swiper-button-prev cat-prev  swipe-arrow" data-display="btn-none">
                <i class="fa-solid fa-arrow-left-long"></i>
            </div>
            <div class="swiper-button-next cat-after swipe-arrow" data-display="btn-none">
                <i class="fa-solid fa-arrow-right-long " aria-hidden="true"></i>
            </div>
            <div class="container-fluid ">
                <div class="container-fluid p-0">


                    <div class="description-category stacked-centering mt-5 mb-5">
                        <h2 class="desc-title">Shop By category</h2>
                        <span>Lorem ipsum dolor sit amet consectetur <br>adipisicing elit . Praesentium veritatis porro
                            vel.</span>
                    </div>



                    <div class="container-fluid  w-100 position-relative ">



                        <div class="swiper-category swiper ">

                            <div class="swiper-wrapper category-slide">
                                <div class="swiper-slide">
                                    <div class="card  bg-light mb-3 card-category-design ">
                                        <div class="card-category-content stacked-centering">
                                            <div class="card-category-img">
                                                <img loading="lazy" src="<?php echo toyshop_img( 'teady-bear-removebg-preview.png' ); ?>"
                                                    class="card-category-subImg" alt="">
                                            </div>
                                            <div class="card-category-txt">
                                                Dolls
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="card  bg-light mb-3 card-category-design">
                                        <div class="card-category-content stacked-centering">
                                            <div class="card-category-img">
                                                <img loading="lazy"
                                                    src="<?php echo toyshop_img( 'boots-rolling-pony-model-685-removebg-preview.png' ); ?>"
                                                    class="card-category-subImg" alt="">
                                            </div>
                                            <div class="card-category-txt">
                                                Rocks & Rides
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="card  bg-light mb-3 card-category-design">
                                        <div class="card-category-content stacked-centering">
                                            <div class="card-category-img">
                                                <img loading="lazy" src="<?php echo toyshop_img( 'bouncers-removebg-preview.png' ); ?>"
                                                    class="card-category-subImg" alt="">
                                            </div>
                                            <div class="card-category-txt">
                                                Indoor Play
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="card  bg-light mb-3 card-category-design">
                                        <div class="card-category-content stacked-centering">
                                            <div class="card-category-img">
                                                <img loading="lazy" src="<?php echo toyshop_img( 'toy_figure-removebg-preview.png' ); ?>"
                                                    class="card-category-subImg" alt="">
                                            </div>
                                            <div class="card-category-txt">
                                                Toy Figures
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="card  bg-light mb-3 card-category-design">
                                        <div class="card-category-content stacked-centering">
                                            <div class="card-category-img">
                                                <img loading="lazy" src="<?php echo toyshop_img( 'out_toys-removebg-preview.png' ); ?>"
                                                    style="width: 200px !important; height:100% !important ; transform:translateX(-20%)"
                                                    class="card-category-subImg" alt="">
                                            </div>
                                            <div class="card-category-txt">
                                                Out Door Toys
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="swiper-slide">
                                    <div class="card  bg-light mb-3 card-category-design">
                                        <div class="card-category-content stacked-centering">
                                            <div class="card-category-img">
                                                <img loading="lazy" src="<?php echo toyshop_img( 'kid-games-removebg-preview.png' ); ?>"
                                                    class="card-category-subImg" alt="">
                                            </div>
                                            <div class="card-category-txt">
                                                Games and Puzzles
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="card  bg-light mb-3 card-category-design">
                                        <div class="card-category-content stacked-centering">
                                            <div class="card-category-img">
                                                <img loading="lazy" src="<?php echo toyshop_img( 'books_for_kdis-removebg-preview.png' ); ?>"
                                                    class="card-category-subImg" alt="">
                                            </div>
                                            <div class="card-category-txt">
                                                Books For Kids
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>




                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-5 mb-5 ">

        <div class=" max stacked-centering h-100">
            <div class="container-fluid p-0">


                <div class="description-category stacked-centering bg- mb-4">
                    <h2 class="desc-title text-dark">Shop By Ages</h2>
                    <span class="text-dark">Lorem ipsum dolor sit amet consectetur <br>adipisicing elit .
                        Praesentium
                        veritatis porro
                        vel.</span>
                </div>



                <div class="container-fluid position-relative h-100 p-0 ">


                    <div class="swiper-stars swiper ">
                        <div class="swiper-wrapper category-slide">


                            <div class="swiper-slide h-100">

                                <div class="star-container d-flex align-items-center justify-content-center">

                                    <div class="shape-holder position-relative">
                                        <span style="color: #00bbae;"> <svg width="153" height="150"
                                                viewBox="0 0 153 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M122.599 42.1969C114.229 41.8725 107.392 35.1248 107.009 26.6254C106.498 15.4659 102.983 2.23015 89.4374 0.218833C75.1247 -1.85736 65.9876 11.2486 60.9398 22.2135C57.2977 30.129 49.2468 34.9302 40.6848 34.4111C26.2443 33.5677 6.05318 34.9302 1.06929 48.0362C-3.46732 59.8445 7.2672 72.0422 17.5544 80.4118C25.6053 87.0297 28.3529 98.319 24.3274 107.986C19.0879 120.638 15.957 136.923 29.7586 143.606C43.5601 150.289 57.4255 140.881 66.6904 131.603C73.08 125.245 83.3672 125.374 89.5651 131.992C99.5968 142.633 114.101 154.506 125.027 148.277C135.954 142.049 133.078 125.05 128.925 112.333C125.986 103.25 128.669 93.2583 135.762 86.9648C144.963 78.7898 155.25 66.9166 152.567 56.2112C149.947 45.4409 134.931 42.651 122.599 42.1969Z"
                                                    fill="currentColor"></path>
                                            </svg></span>
                                        <div class="age_container ">
                                            <h3 class="age"><a class="text-white" href="/">0-3 years</a></h3>
                                        </div>
                                    </div>


                                </div>



                            </div>
                            <div class="swiper-slide h-100">
                                <div class="star-container d-flex align-items-center justify-content-center">

                                    <div class="shape-holder position-relative">
                                        <span style="color: #FF40B8;"> <svg width="153" height="150"
                                                viewBox="0 0 153 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M122.599 42.1969C114.229 41.8725 107.392 35.1248 107.009 26.6254C106.498 15.4659 102.983 2.23015 89.4374 0.218833C75.1247 -1.85736 65.9876 11.2486 60.9398 22.2135C57.2977 30.129 49.2468 34.9302 40.6848 34.4111C26.2443 33.5677 6.05318 34.9302 1.06929 48.0362C-3.46732 59.8445 7.2672 72.0422 17.5544 80.4118C25.6053 87.0297 28.3529 98.319 24.3274 107.986C19.0879 120.638 15.957 136.923 29.7586 143.606C43.5601 150.289 57.4255 140.881 66.6904 131.603C73.08 125.245 83.3672 125.374 89.5651 131.992C99.5968 142.633 114.101 154.506 125.027 148.277C135.954 142.049 133.078 125.05 128.925 112.333C125.986 103.25 128.669 93.2583 135.762 86.9648C144.963 78.7898 155.25 66.9166 152.567 56.2112C149.947 45.4409 134.931 42.651 122.599 42.1969Z"
                                                    fill="currentColor"></path>
                                            </svg></span>
                                        <div class="age_container ">
                                            <h3 class="age"><a class="text-white" href="/">4-5 years</a></h3>
                                        </div>
                                    </div>


                                </div>



                            </div>

                            <div class="swiper-slide h-100">
                                <div class="star-container d-flex align-items-center justify-content-center">

                                    <div class="shape-holder position-relative">
                                        <span style="color: #00954B;"> <svg width="153" height="150"
                                                viewBox="0 0 153 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M122.599 42.1969C114.229 41.8725 107.392 35.1248 107.009 26.6254C106.498 15.4659 102.983 2.23015 89.4374 0.218833C75.1247 -1.85736 65.9876 11.2486 60.9398 22.2135C57.2977 30.129 49.2468 34.9302 40.6848 34.4111C26.2443 33.5677 6.05318 34.9302 1.06929 48.0362C-3.46732 59.8445 7.2672 72.0422 17.5544 80.4118C25.6053 87.0297 28.3529 98.319 24.3274 107.986C19.0879 120.638 15.957 136.923 29.7586 143.606C43.5601 150.289 57.4255 140.881 66.6904 131.603C73.08 125.245 83.3672 125.374 89.5651 131.992C99.5968 142.633 114.101 154.506 125.027 148.277C135.954 142.049 133.078 125.05 128.925 112.333C125.986 103.25 128.669 93.2583 135.762 86.9648C144.963 78.7898 155.25 66.9166 152.567 56.2112C149.947 45.4409 134.931 42.651 122.599 42.1969Z"
                                                    fill="currentColor"></path>
                                            </svg></span>
                                        <div class="age_container ">
                                            <h3 class="age"><a class="text-white" href="/">6-7 years</a></h3>
                                        </div>
                                    </div>


                                </div>



                            </div>
                            <div class="swiper-slide h-100">
                                <div class="star-container d-flex align-items-center justify-content-center">

                                    <div class="shape-holder position-relative">
                                        <span style="color: #F0344F;"> <svg width="153" height="150"
                                                viewBox="0 0 153 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M122.599 42.1969C114.229 41.8725 107.392 35.1248 107.009 26.6254C106.498 15.4659 102.983 2.23015 89.4374 0.218833C75.1247 -1.85736 65.9876 11.2486 60.9398 22.2135C57.2977 30.129 49.2468 34.9302 40.6848 34.4111C26.2443 33.5677 6.05318 34.9302 1.06929 48.0362C-3.46732 59.8445 7.2672 72.0422 17.5544 80.4118C25.6053 87.0297 28.3529 98.319 24.3274 107.986C19.0879 120.638 15.957 136.923 29.7586 143.606C43.5601 150.289 57.4255 140.881 66.6904 131.603C73.08 125.245 83.3672 125.374 89.5651 131.992C99.5968 142.633 114.101 154.506 125.027 148.277C135.954 142.049 133.078 125.05 128.925 112.333C125.986 103.25 128.669 93.2583 135.762 86.9648C144.963 78.7898 155.25 66.9166 152.567 56.2112C149.947 45.4409 134.931 42.651 122.599 42.1969Z"
                                                    fill="currentColor"></path>
                                            </svg></span>
                                        <div class="age_container ">
                                            <h3 class="age"><a class="text-white" href="/">8-9 years</a></h3>
                                        </div>
                                    </div>


                                </div>

                            </div>


                            <div class="swiper-slide h-100">

                                <div class="star-container d-flex align-items-center justify-content-center">

                                    <div class="shape-holder position-relative">
                                        <span style="color: #01729D;"> <svg width="153" height="150"
                                                viewBox="0 0 153 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M122.599 42.1969C114.229 41.8725 107.392 35.1248 107.009 26.6254C106.498 15.4659 102.983 2.23015 89.4374 0.218833C75.1247 -1.85736 65.9876 11.2486 60.9398 22.2135C57.2977 30.129 49.2468 34.9302 40.6848 34.4111C26.2443 33.5677 6.05318 34.9302 1.06929 48.0362C-3.46732 59.8445 7.2672 72.0422 17.5544 80.4118C25.6053 87.0297 28.3529 98.319 24.3274 107.986C19.0879 120.638 15.957 136.923 29.7586 143.606C43.5601 150.289 57.4255 140.881 66.6904 131.603C73.08 125.245 83.3672 125.374 89.5651 131.992C99.5968 142.633 114.101 154.506 125.027 148.277C135.954 142.049 133.078 125.05 128.925 112.333C125.986 103.25 128.669 93.2583 135.762 86.9648C144.963 78.7898 155.25 66.9166 152.567 56.2112C149.947 45.4409 134.931 42.651 122.599 42.1969Z"
                                                    fill="currentColor"></path>
                                            </svg></span>
                                        <div class="age_container ">
                                            <h3 class="age"><a class="text-white" href="/">10-11 years</a></h3>
                                        </div>
                                    </div>


                                </div>


                            </div>
                            <div class="swiper-slide h-100">
                                <div class="star-container d-flex align-items-center justify-content-center">

                                    <div class="shape-holder position-relative">
                                        <span style="color: #FA8904;"> <svg width="153" height="150"
                                                viewBox="0 0 153 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M122.599 42.1969C114.229 41.8725 107.392 35.1248 107.009 26.6254C106.498 15.4659 102.983 2.23015 89.4374 0.218833C75.1247 -1.85736 65.9876 11.2486 60.9398 22.2135C57.2977 30.129 49.2468 34.9302 40.6848 34.4111C26.2443 33.5677 6.05318 34.9302 1.06929 48.0362C-3.46732 59.8445 7.2672 72.0422 17.5544 80.4118C25.6053 87.0297 28.3529 98.319 24.3274 107.986C19.0879 120.638 15.957 136.923 29.7586 143.606C43.5601 150.289 57.4255 140.881 66.6904 131.603C73.08 125.245 83.3672 125.374 89.5651 131.992C99.5968 142.633 114.101 154.506 125.027 148.277C135.954 142.049 133.078 125.05 128.925 112.333C125.986 103.25 128.669 93.2583 135.762 86.9648C144.963 78.7898 155.25 66.9166 152.567 56.2112C149.947 45.4409 134.931 42.651 122.599 42.1969Z"
                                                    fill="currentColor"></path>
                                            </svg></span>
                                        <div class="age_container ">
                                            <h3 class="age"><a class="text-white" href="/">+12 years</a></h3>
                                        </div>
                                    </div>


                                </div>


                            </div>



                        </div>

                    </div>

                </div>



            </div>

        </div>
    </div>
    <div class="container-fluid p-0 mt-5 beige-theme ">
        <div class="max h-100 flex-center">
            <div class="container-fluid p-0 ">
                <div class="row mb-5 row-cols-lg-2 row-cols-1  mt-5 ">
                    <div class="col-md-6 col-12  justify-content-center d-flex justify-content-md-start">
                        <h2 class="m-0">Deal of the day</h2>
                    </div>
                    <div class="col-md-6 col-12 d-flex justify-content-center d-flex justify-content-md-end">
                        <div class="explore-btn btn-effect">
                            <span class="move-left">Explore all</span>
                            <i class="fa-solid ms-2 move-right fa-arrow-right"></i>
                        </div>

                    </div>

                </div>
                <div class="row row-cols-lg-2 row-cols-1 row-cols-sm-1">
                    <div class="col-lg-6 col-12">
                        <div class="card mb-3" data-filter="products">
                            <div class="row g-0">
                                <div class="col-md-4 beige-theme flex-center">
                                    <div class="w-100 flex-center container-fluid">
                                        <img loading="lazy" src="<?php echo toyshop_img( 'guitar-outdoor-blue-removebg-preview.png' ); ?>"
                                            class="img-fluid rounded-start w-75" alt="...">
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body  pb-0 ">
                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-3">Action figure</p>
                                        </h5>


                                        <a class="mb-3 mt-2 card-text">Marvel: Dive into the marvelous world of
                                            spidey!
                                        </a>
                                        <p class="d-flex mb-3 align-items-center">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color">25.00$</h3>

                                        <div class="footer-card mt-2 mb-0">
                                            <ul class="p-0 flex-width" data-off="card">
                                                <li class="card-btn flex-center container-fluid m-0 w-50 full-width">
                                                    <i class="fas fa-shopping-basket fa-sm "></i>
                                                    <span class="ms-2">Add To Cart</span>
                                                </li>
                                                <div class="card-pop-card full-width">
                                                    <li class="round filter-round icon eye ">
                                                        <div class="icon-tooltip">
                                                            View
                                                        </div>
                                                        <div class="round-pop  hover-icon-primary"><i
                                                                class="far fa-heart fa-lg "></i></div>

                                                    </li>
                                                    <li class="round filter-round icon eye ">
                                                        <div class="icon-tooltip">
                                                            View
                                                        </div>
                                                        <div class="round-pop hover-icon-primary"><i
                                                                class="fa-solid fa-code-compare fa-lg "></i></div>

                                                    </li>
                                                    <li class="round filter-round icon eye ">
                                                        <div class="icon-tooltip">
                                                            View
                                                        </div>
                                                        <div class="round-pop hover-icon-primary"><i
                                                                class="fa-regular fa-eye fa-sm"></i></div>

                                                    </li>
                                                </div>
                                            </ul>
                                        </div>



                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="card mb-3" data-filter="products">
                            <div class="row g-0">
                                <div class="col-md-4 flex-center beige-theme">

                                    <div class="w-100 flex-center container-fluid">
                                        <img loading="lazy" src="<?php echo toyshop_img( 'kitchen-toys-removebg-preview.png' ); ?>"
                                            class="img-fluid rounded-start w-75" alt="...">
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body  pb-0">
                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-3">Action figure</p>
                                        </h5>


                                        <a class="mb-3 mt-2 card-text">Marvel: Dive into the marvelous world of
                                            spidey!
                                        </a>
                                        <p class="d-flex mb-3 align-items-center">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color">25.00$</h3>

                                        <div class="footer-card mt-2 mb-0">
                                            <ul class="p-0 flex-width" data-off="card">
                                                <li class="card-btn flex-center container-fluid m-0 w-50 full-width">
                                                    <i class="fas fa-shopping-basket fa-sm "></i>
                                                    <span class="ms-2">Add To Cart</span>
                                                </li>
                                                <div class="card-pop-card full-width">
                                                    <li class="round filter-round icon eye ">
                                                        <div class="icon-tooltip">
                                                            View
                                                        </div>
                                                        <div class="round-pop  hover-icon-primary"><i
                                                                class="far fa-heart fa-lg "></i></div>

                                                    </li>
                                                    <li class="round filter-round icon eye ">
                                                        <div class="icon-tooltip">
                                                            View
                                                        </div>
                                                        <div class="round-pop hover-icon-primary"><i
                                                                class="fa-solid fa-code-compare fa-lg "></i></div>

                                                    </li>
                                                    <li class="round filter-round icon eye ">
                                                        <div class="icon-tooltip">
                                                            View
                                                        </div>
                                                        <div class="round-pop hover-icon-primary"><i
                                                                class="fa-regular fa-eye fa-sm"></i></div>

                                                    </li>
                                                </div>
                                            </ul>
                                        </div>



                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="container-fluid p-0 mb-5">

        <div class="max">
            <div id="special_items_grid" class="row mt-5 g-5 mb-5">

                <div class="col-lg-4   m-0 h-25">
                    <div class="card p-4">
                        <h2 class="title-home shop_product_text font-weight-bold mb-4 mt-2">
                            Special Items</h2>
                        <div class="container-fluid">
                            <div class="row row row-cols-lg-1 row-cols-md-2 row-cols-1">
                                <div class="col mb-3" data-filter="products">
                                    <div class="row g-0" data-hover="img_toggle" id="shop-hover">
                                        <div class="col-md-4  flex-center">
                                            <div class="bg-grey rounded-3 h-100 w-100 flex-center
                                                ">
                                                <img loading="lazy" src="<?php echo toyshop_img( 'slide-game.png' ); ?>" data-img="change"
                                                    class="rounded-start img-special-items card-img-scaling-hover img-fluid"
                                                    alt="...">
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card-body  pb-0 pt-0">
                                                <div class="rates ">
                                                    <a href="" target="_blank" class=" m-0">Action figure</a>
                                                </div>


                                                <a class=" card-text">Dive into the marvelous
                                                    world..
                                                </a>
                                                <div>
                                                    <span class="color">25.00$</span>
                                                </div>




                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col mb-3" data-filter="products">
                                    <div class="row g-0" id="shop-hover">
                                        <div class="col-md-4  flex-center">
                                            <div class="bg-grey rounded-3 h-100 w-100 flex-center
                                                ">
                                                <img loading="lazy" src="<?php echo toyshop_img( 'doll-dog-removebg-preview.png' ); ?>"
                                                    class="img-fluid rounded-start img-special-items card-img-scaling-hover"
                                                    alt="...">
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card-body  pb-0 pt-0">
                                                <div class="rates ">
                                                    <a href="" target="_blank" class=" m-0">Action figure</a>
                                                </div>


                                                <a class=" card-text">Dive into the marvelous
                                                    world..
                                                </a>
                                                <div>
                                                    <span class="color">25.00$</span>
                                                </div>




                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col mb-3" data-filter="products">
                                    <div class="row g-0" id="shop-hover">
                                        <div class="col-md-4  flex-center">
                                            <div class="bg-grey rounded-3 h-100 w-100 flex-center
                                                ">
                                                <img loading="lazy"
                                                    src="<?php echo toyshop_img( 'guitar-outdoor-blue-removebg-preview.png' ); ?>"
                                                    class="img-fluid rounded-start img-special-items card-img-scaling-hover"
                                                    alt="...">
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card-body  pb-0 pt-0">
                                                <div class="rates ">
                                                    <a href="" target="_blank" class=" m-0">Action figure</a>
                                                </div>


                                                <a class=" card-text">Dive into the marvelous
                                                    world..
                                                </a>
                                                <div>
                                                    <span class="color">25.00$</span>
                                                </div>




                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col mb-3" data-filter="products">
                                    <div class="row g-0" id="shop-hover" data-hover="img_toggle">
                                        <div class="col-md-4  flex-center">
                                            <div class="bg-grey rounded-3 h-100 w-100 flex-center
                                                " id="shop-hover">
                                                <img loading="lazy" src="<?php echo toyshop_img( 'swimming-tyre-removebg-preview.png' ); ?>"
                                                    class="img-fluid rounded-start img-special-items card-img-scaling-hover"
                                                    alt="...">
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card-body  pb-0 pt-0">
                                                <div class="rates ">
                                                    <a href="" target="_blank" class=" m-0">Action figure</a>
                                                </div>


                                                <a class=" card-text">Dive into the marvelous
                                                    world..
                                                </a>
                                                <div>
                                                    <span class="color">25.00$</span>
                                                </div>




                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col mb-3" data-filter="products">
                                    <div class="row g-0" id="shop-hover" data-hover="img_toggle">
                                        <div class="col-md-4  flex-center">
                                            <div class="bg-grey rounded-3 h-100 w-100 flex-center
                                                ">
                                                <img loading="lazy" src="<?php echo toyshop_img( 'larger-slide.png' ); ?>"
                                                    class="img-fluid rounded-start img-special-items card-img-scaling-hover"
                                                    alt="...">
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card-body  pb-0 pt-0">
                                                <div class="rates ">
                                                    <a href="" target="_blank" class=" m-0">Action figure</a>
                                                </div>


                                                <a class=" card-text">Dive into the marvelous
                                                    world..
                                                </a>
                                                <div>
                                                    <span class="color">25.00$</span>
                                                </div>




                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col mb-3" data-filter="products">
                                    <div class="row g-0" id="shop-hover" data-hover="img_toggle">
                                        <div class="col-md-4  flex-center">
                                            <div class="bg-grey rounded-3 h-100 w-100 flex-center
                                                ">
                                                <img loading="lazy" src="<?php echo toyshop_img( 'kitchen-toys-removebg-preview.png' ); ?>"
                                                    class="img-fluid rounded-start img-special-items card-img-scaling-hover"
                                                    alt="...">

                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card-body  pb-0 pt-0">
                                                <div class="rates ">
                                                    <a href="" target="_blank" class=" m-0">Action figure</a>
                                                </div>


                                                <a class=" card-text">Dive into the marvelous
                                                    world..
                                                </a>
                                                <div>
                                                    <span class="color">25.00$</span>
                                                </div>




                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>






                </div>

                <div class="col-lg-8  ">
                    <div class="container-fluid p-0 mb-5">
                        <div class="row row-cols-2">
                            <div class="col-6    d-flex justify-content-start ">
                                <h2 class="m-0"><span><img class="" src="<?php echo toyshop_img( 'flames-removebg-preview.png' ); ?>" alt=""
                                            height="50px" width="100px"></span> Hot
                                    Deal</h2>
                            </div>
                            <div class="col-6  d-flex justify-content-end">
                                <div class="explore-btn btn-effect">
                                    <span class="move-left">Explore all</span>
                                    <i class="fa-solid ms-2 move-right fa-arrow-right"></i>
                                </div>

                            </div>

                        </div>
                    </div>
                    <div class="container-fluid p-0" id="hot-deals">
                        <div class="row g-3  row g-3 row-cols-md-3 row-cols-xl-4 row-cols-1 ">

                            <div class="col-md-4 col-xl-3 col-12 flex-center ">
                                <div class="card h-100 p-0  " data-filter="products" id="shop-hover"
                                    data-hover="img_toggle">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img loading="lazy" src="<?php echo toyshop_img( 'larger-slide.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-4 col-xl-3 col-12 flex-center">
                                <div class="card h-100 p-0" data-filter="products" id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class=" h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'guitar-music-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-4 col-xl-3 col-12 flex-center">
                                <div class="card h-100 p-0" data-filter="products" id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class=" h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'swimming-tyre-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-4 col-xl-3 col-12 flex-center">
                                <div class="card h-100 p-0" data-filter="products" id="shop-hover"
                                    data-hover="img_toggle">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class=" h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'blue-lego-car-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-4 col-xl-3 col-12 flex-center">
                                <div class="card h-100 p-0" data-filter="products" id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class=" h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'doll-dog-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>



                            <div class="col-md-4 col-xl-3 col-12 flex-center">
                                <div class="card h-100 p-0" data-filter="products" id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class=" h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'teady-bear-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-4 col-xl-3 col-12 flex-center">
                                <div class="card h-100 p-0" data-filter="products" id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class=" h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'toy_figure-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-4 col-xl-3 col-12 flex-center">
                                <div class="card h-100 p-0  " data-filter="products" id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class=" h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'rafe3a-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>







                        </div>
                    </div>
                </div>

            </div>

            <div class="container-fluid p-0">
                <div class="row row-cols-lg-2 row-cols-sm-1 g-4">
                    <div class="col-12 col-lg-6">
                        <div class="container-fluid  position-relative overflow-hidden   bg-yellow rounded-4">




                            <div class="entry-img-halloween position-absolute h-100">
                                <img src="<?php echo toyshop_img( 'halloween-removebg-preview.png' ); ?> " class="h-100" alt="">
                            </div>
                            <div class="entry-txt position-relative p-4">
                                <h2 class="entry-title ">Halloween Day<br>
                                    Toy Set</h2>
                                <div class="banner-text">Discover Amazing Offers!</div>
                                <a class="entry-btn flex-center btn-effect border-dark text-white bg-dark">
                                    <span class="move-left">See Collection</span> <i
                                        class="fa-solid ms-2 move-right fa-arrow-right "></i>
                                </a>



                            </div>


                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="container-fluid  position-relative overflow-hidden   shop-bg-red rounded-4">




                            <div class="entry-img-halloween position-absolute h-100">
                                <img src="<?php echo toyshop_img( 'happy_kids-removebg-preview.png' ); ?> " class="h-100" alt="">
                            </div>
                            <div class="entry-txt position-relative p-4">
                                <h2 class="entry-title  text-white">Halloween Day<br>
                                    Toy Set</h2>
                                <div class="banner-text text-white">Discover Amazing Offers!</div>
                                <a class="entry-btn flex-center btn-effect border-white
                                       bg-white">
                                    <span class="move-left dark-entry-txt">See Collection</span> <i
                                        class="fa-solid ms-2 move-right dark-entry-txt fa-arrow-right movr-left"></i>
                                </a>



                            </div>


                        </div>
                    </div>

                </div>
            </div>
            <div class="container-fluid p-0 beige-theme">

            </div>

        </div>

    </div>
    <div class="container-fluid beige-theme" id="popular-toys">

        <div class=" max position-relative stacked-centering h-100 container-category">
            <div class="swiper-button-prev popular-prev-arrow cat-prev swipe-arrow" data-display="btn-none" tabindex="0"
                role="button" style="transform: translateX(-30px); opacity: 0;">
                <i class="fa-solid fa-arrow-left-long"></i>
            </div>
            <div class="swiper-button-next cat-after popular-after-arrow swipe-arrow" data-display="btn-none"
                tabindex="0" role="button" style="transform: translateX(30px); opacity: 0;">
                <i class="fa-solid fa-arrow-right-long " aria-hidden="true"></i>
            </div>
            <div class="container-fluid p-0">



                <div class="description-category stacked-centering mt-5 mb-5">
                    <h2 class="desc-title text-dark ">Explore Popular Set</h2>
                    <span class="text-dark ">Lorem ipsum dolor sit amet consectetur <br>adipisicing elit .
                        Praesentium veritatis porro
                        vel.</span>
                </div>
                <div class="container-fluid w-100 position-relative p-0 mb-5">



                    <div class="swiper_popular swiper swiper-initialized  swiper-horizontal swiper-backface-hidden">

                        <div class="swiper-wrapper  category-slide" id="swiper-wrapper-fca6a10ae7e0f2f89"
                            aria-live="polite">

                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0 " id="shop-hover" data-hover="img_toggle">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'kitchen-toys-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>

                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0  " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'toy_figure-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>

                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0  " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'mini_kitchen-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>

                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0  " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'rafe3a-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>
                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0  " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'guitar-outdoor-removebg-preview.png' ); ?>
                                            " class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>


                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0  " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'mind_build-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>

                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0  " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'swimming-tyre-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>

                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0  " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'doll-dog-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>

                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0  " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'venom-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>

                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0  " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'blue-electric_car-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>

                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0  " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 'orange_robot-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>

                            <div class="swiper-slide inToys" data-filter="products">
                                <div class="card h-100 p-0  " id="shop-hover">
                                    <ul class="p-0 position-absolute" data-filter="pop-up">
                                        <div class="card-pop-column ">
                                            <li class="round filter-round icon eye ">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop  hover-icon-primary"><i
                                                        class="far fa-heart fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="compare"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-solid fa-code-compare fa-lg "></i></div>

                                            </li>
                                            <li class="round filter-round icon eye " data-filter="eye"
                                                style="transform: translateY(10px); opacity: 0;">
                                                <div class="icon-tooltip-col">
                                                    View
                                                </div>
                                                <div class="round-pop hover-icon-primary"><i
                                                        class="fa-regular fa-eye fa-sm"></i></div>

                                            </li>




                                        </div>
                                    </ul>

                                    <div class="container-fluid p-0 flex-center h-100">
                                        <div class="w-100 h-100 flex-center">
                                            <img src="<?php echo toyshop_img( 's-removebg-preview.png' ); ?>"
                                                class="card-img-top  card-img-scaling-hover " alt="...">
                                        </div>
                                    </div>

                                    <div class="card-body  bg-white position-relative"
                                        style="transform: translateY(0px);">

                                        <h5 class="card-title ">
                                            <p class="rates m-0 mb-2">outdoor</p>
                                        </h5>

                                        <a class="card-text mb-1">
                                            Trampoline: where joy is immersive
                                        </a>
                                        <p class="d-flex align-items-center mb-1">

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                                            </span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>

                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                <i class="fa-solid fa-star" style="color: #FFD43B;"></i></span>
                                            <span>
                                                (5)
                                            </span>
                                        </p>
                                        <h3 class="color mb-0" data-product="price">25.00$</h3>
                                    </div>

                                    <div class="filter-button card-btn mt-0 w-100 text-center" id="filter-transition"
                                        type="button" style="bottom: -44px; opacity: 0;">
                                        <i class="fas fa-shopping-basket fa-sm " data-filter="shopping-cart"></i>
                                        pre-order
                                    </div>

                                </div>
                            </div>


                        </div>

                        <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                    </div>




                </div>


            </div>
        </div>
    </div>

    <div class="container-fluid p-0">
        <div class="max stacked-centering">
            <div class="container-fluid p-0 mt-5 mb-5">
                <div class="description-category stacked-centering mt-5 ">
                    <h2 class="desc-title text-dark ">Last News</h2>
                    <span class="text-dark ">Lorem ipsum dolor sit amet consectetur <br>adipisicing elit .
                        Praesentium veritatis porro
                        vel.</span>
                </div>
            </div>
            <div class="container-fluid p-0 mb-5">
                <div class="row g-3">
                    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                        <div class="card" id="shop-hover">
                            <div class="img_tag_container position-relative">
                                <a href="">
                                    <img loading="lazy" src="<?php echo toyshop_img( 'toddlers_playing.jpg' ); ?>"
                                        class="rounded-4 card-img-top card-img-scaling-hover " alt="...">
                                </a>
                                <div class="entry_categories">
                                    <a href="" class="bg-custom-primary text-white">
                                        Top Toys
                                    </a>
                                </div>
                            </div>
                            <div class="entry-content">
                                <ul class="entry-meta">

                                    <li class="post-date shop_product_text"><i class="fa-solid fa-calendar "></i>27 Dec,
                                        2023</li>
                                </ul>


                                <h3 class="entry-title  hover-text-primary"><a
                                        href="https://www.radiustheme.com/demo/wordpress/themes/toyup/toy-emporium-playful-picks-for-kids-delightful-days/">Toy
                                        Toy Emporium: Playful Picks for Kids’ Delightful Days</a></h3>
                                <div class="post-excerpt mt-2">
                                    <p>Lorem ipsum dolor sit amet construct. Quis vel nunc est aliquam luctus.</p>
                                </div>

                                <div class="post-author shop_product_text mt-2 d-flex align-items-center">
                                    <div class="round me-2"> <i class="fa-solid fa-user"></i></div>

                                    Posted By: <a href=""><span class="vcard author author_name"><span
                                                class="fn">admin</span></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                        <div class="card" id="shop-hover">
                            <div class="img_tag_container position-relative">
                                <a href="">
                                    <img loading="lazy" src="<?php echo toyshop_img( 'kid_father_playing.webp' ); ?>"
                                        class="rounded-4 card-img-top card-img-scaling-hover " alt="...">
                                </a>
                                <div class="entry_categories">
                                    <a href="" class="bg-custom-primary text-white">
                                        Top Toys
                                    </a>
                                </div>
                            </div>
                            <div class="entry-content">
                                <ul class="entry-meta">

                                    <li class="post-date shop_product_text"><i class="fa-solid fa-calendar "></i>27 Dec,
                                        2023</li>
                                </ul>


                                <h3 class="entry-title  hover-text-primary"><a
                                        href="https://www.radiustheme.com/demo/wordpress/themes/toyup/toy-emporium-playful-picks-for-kids-delightful-days/">Toy
                                        Toy Emporium: Playful Picks for Kids’ Delightful Days</a></h3>
                                <div class="post-excerpt mt-2">
                                    <p>Lorem ipsum dolor sit amet construct. Quis vel nunc est aliquam luctus.</p>
                                </div>

                                <div class="post-author shop_product_text mt-2 d-flex align-items-center">
                                    <div class="round me-2"> <i class="fa-solid fa-user"></i></div>

                                    Posted By: <a href=""><span class="vcard author author_name"><span
                                                class="fn">admin</span></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                        <div class="card" id="shop-hover">
                            <div class="img_tag_container position-relative">
                                <a href="">
                                    <img loading="lazy" src="<?php echo toyshop_img( 'toys_high_resoultion_3.jpg' ); ?>"
                                        class="rounded-4 card-img-top card-img-scaling-hover " alt="...">
                                </a>
                                <div class="entry_categories">
                                    <a href="" class="bg-custom-primary text-white">
                                        Top Toys
                                    </a>
                                </div>
                            </div>
                            <div class="entry-content">
                                <ul class="entry-meta">

                                    <li class="post-date shop_product_text"><i class="fa-solid fa-calendar "></i>27 Dec,
                                        2023</li>
                                </ul>


                                <h3 class="entry-title  hover-text-primary"><a
                                        href="https://www.radiustheme.com/demo/wordpress/themes/toyup/toy-emporium-playful-picks-for-kids-delightful-days/">Toy
                                        Toy Emporium: Playful Picks for Kids’ Delightful Days</a></h3>
                                <div class="post-excerpt mt-2">
                                    <p>Lorem ipsum dolor sit amet construct. Quis vel nunc est aliquam luctus.</p>
                                </div>

                                <div class="post-author shop_product_text mt-2 d-flex align-items-center">
                                    <div class="round me-2"> <i class="fa-solid fa-user"></i></div>

                                    Posted By: <a href=""><span class="vcard author author_name"><span
                                                class="fn">admin</span></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
                        <div class="card" id="shop-hover">
                            <div class="img_tag_container position-relative">
                                <a href="">
                                    <img loading="lazy" src="<?php echo toyshop_img( 'kid_play.jpg' ); ?>"
                                        class="rounded-4 card-img-top card-img-scaling-hover " alt="...">
                                </a>
                                <div class="entry_categories">
                                    <a href="" class="bg-custom-primary text-white">
                                        Top Toys
                                    </a>
                                </div>
                            </div>
                            <div class="entry-content">
                                <ul class="entry-meta">

                                    <li class="post-date shop_product_text"><i class="fa-solid fa-calendar "></i>27 Dec,
                                        2023</li>
                                </ul>


                                <h3 class="entry-title  hover-text-primary"><a
                                        href="https://www.radiustheme.com/demo/wordpress/themes/toyup/toy-emporium-playful-picks-for-kids-delightful-days/">Toy
                                        Toy Emporium: Playful Picks for Kids’ Delightful Days</a></h3>
                                <div class="post-excerpt mt-2">
                                    <p>Lorem ipsum dolor sit amet construct. Quis vel nunc est aliquam luctus.</p>
                                </div>

                                <div class="post-author shop_product_text mt-2 d-flex align-items-center">
                                    <div class="round me-2"> <i class="fa-solid fa-user"></i></div>

                                    Posted By: <a href=""><span class="vcard author author_name"><span
                                                class="fn">admin</span></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid bg-custom-primary mt-5">
        <div class="marquee">
            <div class="marquee-item ">
                <h3 class="entry-title ">
                    <span class="flex-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" fill="currentColor"
                            class="flame_icon">
                            <path fill-rule="evenodd"
                                d="M12.963 2.286a.75.75 0 0 0-1.071-.136 9.742 9.742 0 0 0-3.539 6.176 7.547 7.547 0 0 1-1.705-1.715.75.75 0 0 0-1.152-.082A9 9 0 1 0 15.68 4.534a7.46 7.46 0 0 1-2.717-2.248ZM15.75 14.25a3.75 3.75 0 1 1-7.313-1.172c.628.465 1.35.81 2.133 1a5.99 5.99 0 0 1 1.925-3.546 3.75 3.75 0 0 1 3.255 3.718Z"
                                clip-rule="evenodd" />
                        </svg>

                    </span>
                    First your free trial and enjoy 1 months of toyup for $2/month on select plans.
                </h3>

                <h3 class="entry-title ">
                    <span class="flex-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" fill="currentColor"
                            class="flame_icon">
                            <path fill-rule="evenodd"
                                d="M12.963 2.286a.75.75 0 0 0-1.071-.136 9.742 9.742 0 0 0-3.539 6.176 7.547 7.547 0 0 1-1.705-1.715.75.75 0 0 0-1.152-.082A9 9 0 1 0 15.68 4.534a7.46 7.46 0 0 1-2.717-2.248ZM15.75 14.25a3.75 3.75 0 1 1-7.313-1.172c.628.465 1.35.81 2.133 1a5.99 5.99 0 0 1 1.925-3.546 3.75 3.75 0 0 1 3.255 3.718Z"
                                clip-rule="evenodd" />
                        </svg>

                    </span>

                    Next your pro enjoy 5 months of toyup for $10/month on select plans.
                </h3>

                <h3 class="entry-title ">
                    <span class="flex-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" fill="currentColor"
                            class="flame_icon">
                            <path fill-rule="evenodd"
                                d="M12.963 2.286a.75.75 0 0 0-1.071-.136 9.742 9.742 0 0 0-3.539 6.176 7.547 7.547 0 0 1-1.705-1.715.75.75 0 0 0-1.152-.082A9 9 0 1 0 15.68 4.534a7.46 7.46 0 0 1-2.717-2.248ZM15.75 14.25a3.75 3.75 0 1 1-7.313-1.172c.628.465 1.35.81 2.133 1a5.99 5.99 0 0 1 1.925-3.546 3.75 3.75 0 0 1 3.255 3.718Z"
                                clip-rule="evenodd" />
                        </svg>

                    </span>

                    Previus your pro enjoy 10 months of toyup for $20/month on select plans.
                </h3>

                <h3 class="entry-title ">
                    <span class="flex-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" fill="currentColor"
                            class="flame_icon">
                            <path fill-rule="evenodd"
                                d="M12.963 2.286a.75.75 0 0 0-1.071-.136 9.742 9.742 0 0 0-3.539 6.176 7.547 7.547 0 0 1-1.705-1.715.75.75 0 0 0-1.152-.082A9 9 0 1 0 15.68 4.534a7.46 7.46 0 0 1-2.717-2.248ZM15.75 14.25a3.75 3.75 0 1 1-7.313-1.172c.628.465 1.35.81 2.133 1a5.99 5.99 0 0 1 1.925-3.546 3.75 3.75 0 0 1 3.255 3.718Z"
                                clip-rule="evenodd" />
                        </svg>

                    </span>


                    Next your pro enjoy 12 months of toyup for $50/month on select plans.
                </h3>

            </div>

            <div class="marquee-item ">
                <h3 class="entry-title ">
                    <span class="flex-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" fill="currentColor"
                            class="flame_icon">
                            <path fill-rule="evenodd"
                                d="M12.963 2.286a.75.75 0 0 0-1.071-.136 9.742 9.742 0 0 0-3.539 6.176 7.547 7.547 0 0 1-1.705-1.715.75.75 0 0 0-1.152-.082A9 9 0 1 0 15.68 4.534a7.46 7.46 0 0 1-2.717-2.248ZM15.75 14.25a3.75 3.75 0 1 1-7.313-1.172c.628.465 1.35.81 2.133 1a5.99 5.99 0 0 1 1.925-3.546 3.75 3.75 0 0 1 3.255 3.718Z"
                                clip-rule="evenodd" />
                        </svg>

                    </span>
                    First your free trial and enjoy 1 months of toyup for $2/month on select plans.
                </h3>

                <h3 class="entry-title ">
                    <span class="flex-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" fill="currentColor"
                            class="flame_icon">
                            <path fill-rule="evenodd"
                                d="M12.963 2.286a.75.75 0 0 0-1.071-.136 9.742 9.742 0 0 0-3.539 6.176 7.547 7.547 0 0 1-1.705-1.715.75.75 0 0 0-1.152-.082A9 9 0 1 0 15.68 4.534a7.46 7.46 0 0 1-2.717-2.248ZM15.75 14.25a3.75 3.75 0 1 1-7.313-1.172c.628.465 1.35.81 2.133 1a5.99 5.99 0 0 1 1.925-3.546 3.75 3.75 0 0 1 3.255 3.718Z"
                                clip-rule="evenodd" />
                        </svg>

                    </span>

                    Next your pro enjoy 5 months of toyup for $10/month on select plans.
                </h3>

                <h3 class="entry-title ">
                    <span class="flex-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" fill="currentColor"
                            class="flame_icon">
                            <path fill-rule="evenodd"
                                d="M12.963 2.286a.75.75 0 0 0-1.071-.136 9.742 9.742 0 0 0-3.539 6.176 7.547 7.547 0 0 1-1.705-1.715.75.75 0 0 0-1.152-.082A9 9 0 1 0 15.68 4.534a7.46 7.46 0 0 1-2.717-2.248ZM15.75 14.25a3.75 3.75 0 1 1-7.313-1.172c.628.465 1.35.81 2.133 1a5.99 5.99 0 0 1 1.925-3.546 3.75 3.75 0 0 1 3.255 3.718Z"
                                clip-rule="evenodd" />
                        </svg>

                    </span>

                    Previus your pro enjoy 10 months of toyup for $20/month on select plans.
                </h3>

                <h3 class="entry-title ">
                    <span class="flex-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" fill="currentColor"
                            class="flame_icon">
                            <path fill-rule="evenodd"
                                d="M12.963 2.286a.75.75 0 0 0-1.071-.136 9.742 9.742 0 0 0-3.539 6.176 7.547 7.547 0 0 1-1.705-1.715.75.75 0 0 0-1.152-.082A9 9 0 1 0 15.68 4.534a7.46 7.46 0 0 1-2.717-2.248ZM15.75 14.25a3.75 3.75 0 1 1-7.313-1.172c.628.465 1.35.81 2.133 1a5.99 5.99 0 0 1 1.925-3.546 3.75 3.75 0 0 1 3.255 3.718Z"
                                clip-rule="evenodd" />
                        </svg>

                    </span>


                    Next your pro enjoy 12 months of toyup for $50/month on select plans.
                </h3>

            </div>

        </div>

    </div>

    <div class="container-fluid p-0">
        <div class="max">
            <div class="img_link_swiper mt-5 mb-5 swiper mySwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <a href="">
                            <div class="img_swiper-container flex-center w-100">
                                <img loading="lazy" src="<?php echo toyshop_img( 'let' ); ?>'s_party.jpg" class="w-75" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="">
                            <div class="img_swiper-container w-100">
                                <img loading="lazy" src="<?php echo toyshop_img( 'kids_zone_2.jpg' ); ?>" class="" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="">
                            <div class="img_swiper-container w-100">
                                <img loading="lazy" src="<?php echo toyshop_img( 'game_room.jpg' ); ?>" class="w-100" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="">
                            <div class="img_swiper-container flex-center w-100">
                                <img src="<?php echo toyshop_img( 'kids_room_4.webp' ); ?>" class="w-75" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="">
                            <div class="img_swiper-container flex-center w-100">
                                <img src="<?php echo toyshop_img( 'kids_club.jpg' ); ?>" class="w-100" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="">
                            <div class="img_swiper-container flex-center w-100">
                                <img src="<?php echo toyshop_img( 'kids_party-removebg-preview.png' ); ?>" class="w-100" alt="">
                            </div>
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a href="">
                            <div class="img_swiper-container flex-center w-100">
                                <img src="<?php echo toyshop_img( 'kids_club.webp' ); ?>" class="w-100" alt="">
                            </div>
                        </a>
                    </div>

                </div>

            </div>
        </div>

    </div>
<?php
get_footer();
