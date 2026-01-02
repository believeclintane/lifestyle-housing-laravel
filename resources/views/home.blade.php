<x-app-layout>
    <style>
        .header-background{
            width: 100vw;
            height: 100vh;
            background-image: url('./assets/img/axx.jpg');
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
            filter: grayscale(60%);
        }
        .header-background::after{
            position: absolute;
            content: '';
            background-color: red;
            top: 20px;
        }
        .header-background h3{
            margin-top: 200px;
        }
        #headerContent {
    width: 100%;
    height: 50%;
    overflow: hidden;
    position: relative;
}
.hold{
    margin: 0;
  position: absolute;
  top: 50%;
  left: 50%;

  transform: translate(-50%, -50%);
  background-color: #7e7979;
  padding: 20px 40px;
}
video {
    position: inherit;
    object-fit: initial;
  /* width: 400px; */
  height: 100vh;
    min-width: 100%;
    overflow: hidden;
    z-index: -1;
}
@media screen and (max-width: 780px) {
    .hold{
    margin-top: -40px;
  position: relative;
  top: 50%;
  left: 50%;

  transform: 0;
  background-color: #7e7979;
  padding: 20px 20px;
}
}
    </style>
<main id="main">
    <div id="headerContent">


    <video autoplay muted loop id="myVideo">
        <source src="./assets/img/gg.mp4" type="video/mp4">
      </video>
      <div class="hold text-center">
        <h2 class="text-white mb-5">Quality Homes Without Compromise</h2>
<h4>Where dream of home Ownership becomes a reality</h4>
      </div>
    </div>
 {{-- <section class="header-background">
    <div class="container">
        <div class="row">
            <div class="col-md-12  pt-5 mt-4 text-center">


            </div>
        </div>
    </div>
 </section> --}}

    <!-- ======= Services Section ======= -->
    <section class="section-services section-t8">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="title-wrap d-flex justify-content-between">
              <div class="title-box">
                {{-- <h2 class="title-a">Our Services</h2> --}}
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <div class="card-box-c foo">
              <div class="card-header-c d-flex">
                <div class="card-box-ico">
                  <span class="bi bi-cart"></span>
                </div>
                <div class="card-title-c align-self-center">
                  <h2 class="title-c">Lifestyle</h2>
                </div>
              </div>
              <div class="card-body-c">
                <p class="content-c">
                    Lifestyle Housing is known for its commitment to quality, excellence, and creating new benchmark standards for value appreciation of homes .


                    If you are interested in purchasing a residential property from Lifestyle Housing, you can find a list of their completed and ongoing projects on various platforms
                </p>
              </div>
              <div class="card-footer-c">

              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card-box-c foo">
              <div class="card-header-c d-flex">
                <div class="card-box-ico">
                  <span class="bi bi-calendar4-week"></span>
                </div>
                <div class="card-title-c align-self-center">
                  <h2 class="title-c">Rent</h2>
                </div>
              </div>
              <div class="card-body-c">
                <p class="content-c">
                    Renting a home can be a flexible and convenient option, whether you're not ready to commit to buying a home or prefer the flexibility of renting
                </p>
              </div>
              <div class="card-footer-c">

              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card-box-c foo">
              <div class="card-header-c d-flex">
                <div class="card-box-ico">
                  <span class="bi bi-card-checklist"></span>
                </div>
                <div class="card-title-c align-self-center">
                  <h2 class="title-c">Buy</h2>
                </div>
              </div>
              <div class="card-body-c">
                <p class="content-c">
                    Buying a home is an exciting and significant milestone in life. It's important to approach the process with careful consideration and preparation. We provide steps and tips to help guide you through the home buying journey.
                </p>
              </div>
              <div class="card-footer-c">

              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Services Section -->

    <!-- ======= Latest Properties Section ======= -->
    <section class="section-property section-t8">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="title-wrap d-flex justify-content-between">
              <div class="title-box">
                <h2 class="title-a">Latest Properties</h2>
              </div>
              <div class="title-link">
                <a href="property-grid.html">All Property
                  <span class="bi bi-chevron-right"></span>
                </a>
              </div>
            </div>
          </div>
        </div>

        <div id="property-carousel" class="swiper">
          <div class="swiper-wrapper">

            @foreach ($posts as $post)


            <div class="carousel-item-b swiper-slide">
              <div class="card-box-a card-shadow">
                <div class="img-box-a">
                  <img src="/storage/{{$post->firstImage}}" alt="" class="img-a img-fluid">
                </div>
                <div class="card-overlay">
                  <div class="card-overlay-a-content">
                    <div class="card-header-a">
                      <h2 class="card-title-a">
                        <a href="{{route('view',$post)}}"> {{$post->title}}
                      </h2>
                    </div>
                    <div class="card-body-a">
                      <div class="price-box d-flex">
                        <span class="price-a"> {{$post->status}}</span>
                      </div>
                      <a href="{{route('view',$post)}}" class="link-a">Click here to view
                        <span class="bi bi-chevron-right"></span>
                      </a>
                    </div>
                    <div class="card-footer-a">
                      <ul class="card-info d-flex justify-content-around">
                        <li>
                          <h4 class="card-info-title">Area</h4>
                          <span> {{$post->area}}
                          </span>
                        </li>
                        <li>
                          <h4 class="card-info-title">Beds</h4>
                          <span> {{$post->bed}}</span>
                        </li>
                        <li>
                          <h4 class="card-info-title">Baths</h4>
                          <span> {{$post->baths}}</span>
                        </li>
                        <li>
                          <h4 class="card-info-title">Garages</h4>
                          <span> {{$post->garage}}</span>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End carousel item -->

            @endforeach
          </div>
        </div>
        <div class="propery-carousel-pagination carousel-pagination"></div>

      </div>
    </section><!-- End Latest Properties Section -->



    <!-- ======= Testimonials Section ======= -->
    <section class="section-testimonials section-t8 nav-arrow-a">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="title-wrap d-flex justify-content-between">
              <div class="title-box">
                <h2 class="title-a">Testimonials</h2>
              </div>
            </div>
          </div>
        </div>

        <div id="testimonial-carousel" class="swiper">
          <div class="swiper-wrapper">

            <div class="carousel-item-a swiper-slide">
              <div class="testimonials-box">
                <div class="row">
                  <div class="col-sm-12 col-md-6">
                    <div class="testimonial-img">
                      <img src="assets/img/testimonial-1.jpg" alt="" class="img-fluid">
                    </div>
                  </div>
                  <div class="col-sm-12 col-md-6">
                    <div class="testimonial-ico">
                      <i class="bi bi-chat-quote-fill"></i>
                    </div>
                    <div class="testimonials-content">
                      <p class="testimonial-text">
                        My wife and I had a dream of downsizing from our house in Cape Elizabeth into a small condo closer to where we work and play in Portland. American affordable homes and his skilled team helped make that dream a reality. The sale went smoothly, and we just closed on an ideal new place we're excited to call home. Nobody  knows Portland and the peninsula better than American affordable homes. He really listens to clients and goes the extra mile with customer service, too.
                      </p>
                    </div>
                    <div class="testimonial-author-box">
                      <img src="assets/img/mini-testimonial-1.jpg" alt="" class="testimonial-avatar">
                      <h5 class="testimonial-author">Albert & Erika</h5>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End carousel item -->

            <div class="carousel-item-a swiper-slide">
              <div class="testimonials-box">
                <div class="row">
                  <div class="col-sm-12 col-md-6">
                    <div class="testimonial-img">
                      <img src="assets/img/testimonial-2.jpg" alt="" class="img-fluid">
                    </div>
                  </div>
                  <div class="col-sm-12 col-md-6">
                    <div class="testimonial-ico">
                      <i class="bi bi-chat-quote-fill"></i>
                    </div>
                    <div class="testimonials-content">
                      <p class="testimonial-text">
                        After working with American affordable homes to sell my home in 2013, I was convinced that they are the only realtor I’ll ever need. Since then, I’ve bought two properties and sold one, and with each process, American affordable homes’s knowledge, professionalism and terrific instincts have consistently guided us through to excellent outcomes. It is truly a pleasure to work with American affordable homes – I’ve found that they keeps his client’s best interests in sharp focus and you can always trust that they is on top of every detail, big and small, which brings great peace of mind in any real estate transaction.
                      </p>
                    </div>
                    <div class="testimonial-author-box">
                      <img src="assets/img/mini-testimonial-2.jpg" alt="" class="testimonial-avatar">
                      <h5 class="testimonial-author">Pablo & Emma</h5>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End carousel item -->

          </div>
        </div>
        <div class="testimonial-carousel-pagination carousel-pagination"></div>

      </div>
    </section><!-- End Testimonials Section -->

  </main><!-- End #main -->
</x-app-layout>
