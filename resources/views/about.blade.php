<style>
#banner{
    width: 100%;
    height: auto;
    max-height: 550px;
    object-fit: cover;
    border-bottom: rgb(228, 167, 1) dashed 8px;
    box-shadow: 0 4px 2px -2px rgba(0, 0, 0, 0.1);
}
@font-face {
  font-family: 'myHand';
  src: url(css/fonts/KatherineHandwriting-rg2vB.ttf);
}
.container-1{
    background-image: url(images/bg.png);
    object-fit: contain;
    border-bottom: solid 8px rgb(228, 167, 1);
    box-shadow: 0 10px 2px -2px rgba(0, 0, 0, 0.38);
}
.container{
    background-color: rgb(255, 255, 255);
    padding: 5px;
    margin: 5px;
}
.justified-text {
    text-align: justify;
    font-family: 'myHand', sans-serif;
    font-weight: semi-bold;
    font-size: 25px;
}
#hello{
    font-family: 'myHand', sans-serif;
}
#hello h1 {
    font-size: 4rem;
    font-weight: bold;
}
#hello h4 {
    font-size: 3rem;
}
#hello h5 {
    font-size: 2rem;
}
#desc{
    background-color:rgb(255, 255, 255);
    border-right: rgb(88, 65, 2) solid 8px;
    box-shadow: 0 10px 2px -2px rgba(0, 0, 0, 0.38);
}
img {
    transition: transform 0.2s;
}
img:hover {
    transform: scale(1.05);
}
</style>

@extends('layout')
@section('content')
<img src="{{ asset('images/about-me-banner.png') }}" alt="Portfolio" id="banner">
<div class="container-1">
<div class="container" id="header">
    <div class="row justify-content-center">
        <div class="col-md-8">
                <div class="card-body" id="header-body">
                    <div class="row align-items-center">
                        <div class="col-md-7 text-start" id="hello">
                            <h4 class="mb-3">Hello I'm,</h4>
                            <h1 class="mb-3">Melody Cantillo Neypes</h1>
                            <h5>08/01/2002</h5>
                            <h5>Zodiac Sign: Leo</h5>
                            <h5>Age: 23</h5>
                            <h5>Agno, Pangasinan</h5>
                        </div>
                        <div class="col-md-4 text-center">
                            <img src="{{ asset('images/frame-1.png') }}" alt="Profile" style="max-height: 800px;">
                        </div>
                    </div>
                </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="row align-items-center">
                <div class="col-md-4 text-center">
                    <h1 style="font-family: 'myHand', sans-serif; font-size: 4rem; font-weight: bold;">Favorite Color</h1>
                    <div class="mb-3 d-flex justify-content-center gap-3">
                    <span style="display:inline-block; width:50px; height:50px; border-radius:50%; background:rgb(164, 229, 255); border:2px solid #eaa701;"></span>
                    <span style="display:inline-block; width:50px; height:50px; border-radius:50%; background:rgb(6, 72, 110); border:2px solid #eaa701;"></span>
                    <span style="display:inline-block; width:50px; height:50px; border-radius:50%; background:rgb(1, 234, 203); border:2px solid #eaa701;"></span>
                    <span style="display:inline-block; width:50px; height:50px; border-radius:50%; background:rgb(3, 108, 168); border:2px solid #eaa701;"></span>
                    </div>
                </div>
                <div class="col-md-8 justified-text">
                    <h1 style="font-weight: bold;">Who am I?</h1>
                     <p>Hi! I’m a 4th-year BS in Information Technology student at Pangasinan State University- Alaminos City Campus, and I like to tell you that I took the scenic route to get here. I was once an architecture student, but you know may mga bagay talagang nagagawa mo pag nauulol ka, eme, and I found myself shifting to tech—and guess what? I fell in love with it. 
                        I mean, there’s something satisfying about solving logic problems and building digital stuff with just my hands <i>(ang hirap pero keri lang)</i>.
                        Outside of school, I’m your go-to anime binge-watcher, manhwa/manhua reader, and a song listener. I also enjoy singing random songs <i>(pero most of the time umaariba ng mala-Celine Dion)</i>, and I proudly identify myself as a foodie—if it’s edible, I’m interested. 
                        Oh, and here’s a random fact: Itlog akong naipanganak. Yep, dati akong manok, eme, actually sumama yung bahay ko sa akin, ayaw atang paiwan.
                        People say I’m “funny, funny, and funny”—I won’t argue. My ultimate dream? To earn money, buy a house, own a car, and run multiple businesses. 
                        Pero until then, I’m grinding through code and chasing deadlines</p>
                </div>
            </div>
        </div>
    </div>
    <br> <br>
    <div class="row justify-content-center">
        <div class="col-md-12">
                <div class="card-body" id="header-body">
                    <div class="row align-items-center">
                        <div class="col-md-7 text-start">
                            <h1 style="font-family: 'myHand', sans-serif; font-size: 4rem; font-weight: bold; text-align:center;" >My Motto</h1>
                            <img src="{{ asset('images/motto.png') }}" alt="Profile" style="max-height: 800px; align-items: center; display: block; margin-left: auto; margin-right: auto; border-radius: 25px; border:  rgb(228, 167, 1) solid 8px;"> 
                        </div>

                        <div class="col-md-5 text-center">
                            <h1 style="font-family: 'myHand', sans-serif; font-size: 4rem; font-weight: bold;" >My Pet</h1>
                            <img src="{{ asset('images/pechay.jfif') }}" alt="Profile" style="max-height: 200px; border-radius: 25px; box-shadow: 0 10px 2px -2px rgba(255, 252, 96, 0.38); border:  rgb(228, 167, 1) dashed 5px;"> 
                                <br> 
                                <p style="font-family: 'myHand', sans-serif; font-size: 1.3rem; font-weight: bold;" >Pechay</p><br>
                            <img src="{{ asset('images/lettuce.jfif') }}" alt="Profile" style="max-height: 200px; border-radius: 25px; box-shadow: 0 10px 2px -2px rgba(255, 252, 96, 0.38); border:  rgb(228, 167, 1) dashed 5px;">
                            <br> 
                                <p style="font-family: 'myHand', sans-serif; font-size: 1.3rem; font-weight: bold; " >Lettuce</p><br>
                            <img src="{{ asset('images/pepper.jfif') }}" alt="Profile" style="max-height: 226px; border-radius: 25px; box-shadow: 0 10px 2px -2px rgba(255, 252, 96, 0.38); border:  rgb(228, 167, 1) dashed 5px;">
                            <br> 
                                <p style="font-family: 'myHand', sans-serif; font-size: 1.3rem; font-weight: bold;" >Pepper</p><br>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>
</div>
@endsection
