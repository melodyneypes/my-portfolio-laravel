<style>
    #banner{
    width: 100%;
    height: auto;
    max-height: 550px;
    object-fit: cover;
    border-bottom: rgb(228, 167, 1) dashed 8px;
    box-shadow: 0 4px 2px -2px rgba(0, 0, 0, 0.1);
}
img {
    transition: transform 0.2s;
    box-shadow: 0 10px 2px -2px rgba(0, 0, 0, 0.38);
}
img:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 2px -2px rgba(119, 108, 3, 0.47);
}
.outputs{
            height: auto;
            width: 900px;
            display: block;
            margin: auto;
            box-shadow: 2px 2px 4px gray;
        }
.sample{
    font-family: 'myHand', sans-serif;
    font-weight: semi-bold;
    font-size: 30px;
    text-align: center;
    margin: 20px;
    padding: 20px;
    background-color: wheat;
    border-bottom: solid 8px rgb(228, 167, 1);
    box-shadow: 0 10px 2px -2px rgba(0, 0, 0, 0.38);
}
.container img{
    height: auto;
    width: 500px;
    display: block;
    margin: auto;
    box-shadow: 2px 2px 4px gray;
}
@font-face {
  font-family: 'myHand';
  src: url(css/fonts/KatherineHandwriting-rg2vB.ttf);
}

</style>

@extends('layout')

@section('content')
<img src="{{ asset('images/portfolio-banner.png') }}" alt="Portfolio" id="banner">
<div class="sample">
        <h1 style=" font-size: 70px; font-weight: bold; text-align: center; font-family: 'myHand', sans-serif;">Sample Outputs</h1> <br>
        <h2 style="font-size: 50px; font-weight: bold; text-align: center; font-family: 'myHand', sans-serif;">Thumbnail Designs Using Adobe Photoshop CS6</h2> <br>
        <img src="{{ asset('images/amv-thumbnail_watermarked.jpg') }}" alt="Thumbnail" class="outputs"> <br> <br>
        <img src="{{ asset('images/High-Card-Finn.jpg') }}" alt="Thumbnail" class="outputs"> <br> <br>
         <img src="{{ asset('images/glow.jpg') }}" alt="Thumbnail" class="outputs"> <br> <br>

        <br>
        <h2 style="font-size: 50px; font-weight: bold; text-align: center; font-family: 'myHand', sans-serif;">Web Designing Using HTML/CSS/Bootstrap</h2> <br>
        <img src="{{ asset('images/cbt-fest.jpg') }}" alt="Web" class="outputs"> <br> <br>
        <img src="{{ asset('images/e-commerce.jpg') }}" alt="Web" class="outputs"> <br> <br>
        <img src="{{ asset('images/web-blog.jpg') }}" alt="Web" class="outputs"> <br> <br>

        <br>
        <h2 style="font-size: 50px; font-weight: bold; text-align: center; font-family: 'myHand', sans-serif;">Prototype Design Using Figma</h2> <br>
        <img src="{{ asset('images/web-figma.jpg') }}" alt="Prototype" class="outputs"> <br> <br>
        <img src="{{ asset('images/app-1.jpg') }}" alt="Prototype" class="outputs"> <br> <br>
        <img src="{{ asset('images/app-2.jpg') }}" alt="Prototype" class="outputs"> <br> <br>
        <br>

        <div class="container">
            <h2 style="font-size: 50px; font-weight: bold; text-align: center; font-family: 'myHand', sans-serif;"> Photo Editing using Adobe Photoshop CS6</h2>
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <img src="{{ asset('images/duotone.jpg') }}" alt="Prototype" class="outputs"> <br> <br>
                                <img src="{{ asset('images/tear.jpg') }}" alt="Prototype" class="outputs"> <br> <br>
                            </div>
                            <div class="col-md-6">
                                <img src="{{ asset('images/malico.jpg') }}" alt="Prototype" class="outputs"> <br> <br>
                                <img src="{{ asset('images/kfc.jpg') }}" alt="Prototype" class="outputs"> <br> <br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <h2 style="font-size: 50px; font-weight: bold; text-align: center; font-family: 'myHand', sans-serif;">Concept Photography</h2> <br>
        <img src="{{ asset('images/INTERNET ADDICTION.png') }}" alt="Prototype" class="outputs"> <br> <br>
        <br>

        <h2 style="font-size: 50px; font-weight: bold; text-align: center; font-family: 'myHand', sans-serif;">Website using Laravel Framework</h2> <br>
        <img src="{{ asset('images/l-1.jpg') }}" alt="Prototype" class="outputs"> <br> <br>
        <img src="{{ asset('images/l-2.jpeg') }}" alt="Prototype" class="outputs"> <br> <br>
        <br>

        <h2 style="font-size: 50px; font-weight: bold; text-align: center; font-family: 'myHand', sans-serif;">Website using PHP with database Integration</h2> <br>
        <img src="{{ asset('images/landing-page.jpeg') }}" alt="Prototype" class="outputs"> <br> <br>
        <img src="{{ asset('images/php-2.jpg') }}" alt="Prototype" class="outputs"> <br> <br>
        <br>

        <h2 style="font-size: 50px; font-weight: bold; text-align: center; font-family: 'myHand', sans-serif;">Certificates</h2> <br>
        <img src="{{ asset('images/Certificates/Certificate.jpg') }}" alt="Prototype" class="outputs"> <br> <br>
        <img src="{{ asset('images/Certificates/introduction_to_cip.png') }}" alt="Prototype" class="outputs"> <br> <br>
        <img src="{{ asset('images/Certificates/data.jpg') }}" alt="Prototype" class="outputs"> <br> <br>
        <br>

        <h2 style="font-size: 50px; font-weight: bold; text-align: center; font-family: 'myHand', sans-serif;">Badges</h2> <br>
        <img src="{{ asset('images/Certificates/Badges/opswat-introduction-to-critical-infrastructure-protection-icip.png') }}" alt="Prototype" class="outputs"> <br> <br>
    </div>
@endsection
