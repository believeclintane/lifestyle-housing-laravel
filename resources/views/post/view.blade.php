<x-app-layout>
<style>
    .img-fluid{
        height: 450px !important;
        width: 100% !important;
    }
</style>
  <main id="main">

    <!-- ======= Intro Single ======= -->
    <section class="intro-single">
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-lg-8">
            <div class="title-single-box">
              <h1 class="title-single">{{$post->title}}</h1>
              <span class="color-text-a">{{$post->location}}</span>
            </div>
          </div>
          <div class="col-md-12 col-lg-4">
            <nav aria-label="breadcrumb" class="breadcrumb-box d-flex justify-content-lg-end">
              <ol class="breadcrumb">
                <li class="breadcrumb-item">
                  <a href="index.html">Home</a>
                </li>
                <li class="breadcrumb-item">
                  <a href="property-grid.html">Properties</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    {{$post->title}}
                </li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section><!-- End Intro Single-->

    <!-- ======= Property Single ======= -->
    <section class="property-single nav-arrow-b">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <img src="/storage/{{$post->firstImage}}" alt="" class="img-fluid" height="100px">
 </div>
        </div>

        <div class="row">
          <div class="col-sm-12">
            <div class="property-description mt-5">
                {{strip_tags($post->description)}}
            </div>
        <div class="row section-t3">
              <div class="col-sm-12">
                <div class="title-box-d">
                  <h3 class="title-d">Amenities</h3>
                </div>
              </div>
            </div>
           <div class="amenities-list color-text-a">
              <ul class="list-a no-margin">
                @foreach ($post->tags as $tag)
                <li>{{$tag->name}}</li>
                @endforeach


              </ul>
            </div>
            <div class="row justify-content-between">


              <div class="col-md-7 col-lg-4">

                <div class="property-summary">
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="title-box-d section-t4">
                        <h3 class="title-d">Quick Summary</h3>
                      </div>
                    </div>
                  </div>
                  <div class="card card-body mb-2">


                    <div class="summary-list">
                        <ul class="list">

                          <li class="d-flex justify-content-between">
                            <strong>City:</strong>
                            <span>{{$post->city}}</span>
                          </li>
                          <li class="d-flex justify-content-between">
                            <strong>State:</strong>
                            <span>{{$post->state}}</span>
                          </li>
                          <li class="d-flex justify-content-between">
                            <strong>Country:</strong>
                            <span>{{$post->country}}</span>
                          </li>


                        </ul>
                      </div>
                    </div>

                  <div class="summary-list">
                    <ul class="list">

                      <li class="d-flex justify-content-between">
                        <strong>Location:</strong>
                        <span>{{$post->location}}</span>
                      </li>
                      <li class="d-flex justify-content-between">
                        <strong>Property Type:</strong>
                        <span>{{$post->propertyType}}</span>
                      </li>
                      <li class="d-flex justify-content-between">
                        <strong>Status:</strong>
                        <span>{{$post->status}}</span>
                      </li>
                      <li class="d-flex justify-content-between">
                        <strong>Area:</strong>
                        <span>{{$post->area}}
                        </span>
                      </li>
                      <li class="d-flex justify-content-between">
                        <strong>Beds:</strong>
                        <span>{{$post->bed}}</span>
                      </li>
                      <li class="d-flex justify-content-between">
                        <strong>Baths:</strong>
                        <span>{{$post->baths}}</span>
                      </li>
                      <li class="d-flex justify-content-between">
                        <strong>Garage:</strong>
                        <span>{{$post->garage}}</span>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>

           <div class="col-md-5">

<div class="card">
    <div class="card-body">
        <div class="title-box-d">
            <h3 class="title-d">Request More Information</h3>
          </div>
          <p>
            Fill out the information below or call
            (972) 412-0167</p>
            @if(Session::has('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
                @php
                    Session::forget('success');
                @endphp
            </div>
            @endif
          <form action="{{route('submitInfo')}}" method="POST">
            {{ csrf_field() }}
            <div class="form-group mb-1">
                <input type="text" class="d-none" id="inputPost" value="{{$post->title}}"  name="post_name">
              </div>
            <div class="form-group mb-1">
                <input type="text" class="form-control form-control-lg form-control-a" id="inputName" placeholder="Full Name *" name="full_name">
                @error('full_name')
                <span class="text-danger">{{ $message }}</span>
            @endif
              </div>

              <div class="form-group mb-1">
                <input type="email" class="form-control form-control-lg form-control-a" id="inputEmail1" placeholder="Email *" name="email">
                @error('email')
                <span class="text-danger">{{ $message }}</span>
            @endif
              </div>
              <div class="form-group mb-1">
                <input type="number" class="form-control form-control-lg form-control-a" id="inputEmail1" placeholder="Phone *" name="phone">
                @error('phone')
                <span class="text-danger">{{ $message }}</span>
            @endif
              </div>
              <div class="form-group mb-1">
                <textarea id="textMessage" class="form-control" placeholder="Comment *" name="message" cols="45" rows="8" name="message"></textarea>
                @error('message')
                <span class="text-danger">{{ $message }}</span>
            @endif
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-a">Send Message</button>
              </div>
        </form>
    </div>
</div>

           </div>
            </div>
          </div>
          {{-- <div class="tab-pane fade show active" id="pills-video" role="tabpanel" aria-labelledby="pills-video-tab">
            <iframe src="https://player.vimeo.com/video/73221098" width="100%" height="460" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
          </div> --}}
          <div class="col-md-6 mt-5">





            <div class="title-box-d">
                <h3 class="title-d">Gallery</h3>
              </div>
            <div id="property-single-carousel" class="swiper">
                <div class="swiper-wrapper">
                  <div class="carousel-item-b swiper-slide">
                    <img src="/storage/{{$post->image1}}" alt="" class="img-fluid">
                  </div>
                  <div class="carousel-item-b swiper-slide">
                    <img src="/storage/{{$post->image2}}" alt=""  class="img-fluid">
                  </div>
                  <div class="carousel-item-b swiper-slide">
                    <img src="/storage/{{$post->image3}}" alt=""  class="img-fluid">
                  </div>
                  @if ($post->image4 != null)
                  <div class="carousel-item-b swiper-slide">
                    <img src="/storage/{{$post->image4}}" alt=""  class="img-fluid">
                  </div>
                  @endif
                  @if ($post->image5 != null)
                  <div class="carousel-item-b swiper-slide">
                    <img src="/storage/{{$post->image5}}" alt=""  class="img-fluid">
                  </div>
                  @endif
                  @if ($post->image6 != null)
                  <div class="carousel-item-b swiper-slide">
                    <img src="/storage/{{$post->image6}}" alt=""  class="img-fluid">
                  </div>
                  @endif


                </div>  <div class="property-single-carousel-pagination carousel-pagination"></div>
              </div>

          </div>
          <div class="col-md-6">




<iframe
 src="{{$post->price}}"
  width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
    </section><!-- End Property Single-->

  </main><!-- End #main -->
</x-app-layout>
