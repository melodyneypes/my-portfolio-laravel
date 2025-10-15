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
}
img:hover {
    transform: scale(1.05);
}
    img {
        transition: transform 0.2s;
    }
    img:hover {
        transform: scale(1.05);
    }
    #header-body{
        padding: 5px;
    }
    .justified-text {
        text-align: justify;
    }
    #desc{
        background-color:rgb(255, 240, 190);
        border-right: rgb(228, 167, 1) solid 8px;
        box-shadow: 0 4px 2px -2px rgba(0, 0, 0, 0.1);
    }

</style>
@extends('layout')

@section('content')
<img src="{{ asset('images/home-banner.png') }}" alt="Portfolio" id="banner">
<div class="container" id="header">
    <div class="row justify-content-center">
        <div class="col-md-8">
                <div class="card-body" id="header-body">
                    <div class="row align-items-center">
                        <div class="col-md-7 text-start">
                            <h4 class="mb-3">MY NAME IS MELODY</h4>
                            <h1 class="mb-3">I'M A BSIT STUDENT</h1>
                            <h5>4th Year</h5>
                            <a href="#desc" class="btn btn-warning">Read More..</a>
                        </div>
                        <div class="col-md-5 text-center">
                            <img src="{{ asset('images/me.png') }}" alt="Profile" style="max-height: 500px;">
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>

<div class="container mt-5" id="desc">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="row align-items-center">
                <div class="col-md-4 text-center">
                    <img src="{{ asset('images/get.png') }}" alt="Portfolio" style="max-height: 500px;">
                </div>
                <div class="col-md-7 justified-text">
                     <p class="lead">Hello! The name's <strong>Melody Neypes</strong>, currently a 4th Year BSIT student. 
                     One of my mantra these past few days or months is, <i>"Nakakapagod pero keri lang." </i>. Hehehe. (｀∀´)
                     Kidding aside, I am actually one of those people who strive to learn something new. I mean that's a new knowledge right? Something that I can boast, something that I can be proud of.
                     I also enjoy watching anime and my favorite one is actually, Reincarnated as a Slime, I really love watching isekai and fantasy genre.
                     I also love reading manhwa and manhua. I am reading Be the Actor as of the momen
                     Anyways, I hope you'll be able to grasp my personality and what I can offer based on my portfolio. Good day and enjoy! ヘ(^0^)ヘ</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
