<style>
    .container{
        padding: 20px;
        margin: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(147, 150, 0, 0.63);
    }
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
    transform: scale(1);
}
@font-face {
    font-family: 'myHand';
    src: url(css/fonts/KatherineHandwriting-rg2vB.ttf);
}
p {
    font-family: 'myHand', sans-serif;
    font-weight: semi-bold;
    font-size: 25px;
}

</style>


@extends('layout')

@section('content')
<img src="{{ asset('images/contacts-banner.png') }}" alt="Portfolio" id="banner">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
                <div class="row align-items-center">
                    <div class="col-md-6" style="border-right: 8px dotted wheat;"> 
                        <h1 style="font-family: 'myHand', sans-serif; font-size: 4rem; font-weight: bold;"> Contact Me</h1>
                        <p>Feel free to fill up the form or drop me an email. Phone calls work too</p>
                        <p>Phone Number: <strong>0967-490-2544</strong></p>
                        <p>Email address: <strong>melodycantilloneypes@gmail.com</strong></p>
                        <p>Location: <strong>Agno, Pangasinan</strong></p>
                    </div>
                     <div class="col-md-6">
                        <h1 style="font-family: 'myHand', sans-serif; font-size: 3rem; font-weight: bold;">For faster sending of message.</h1>
                        <p>Fill up this form, and I will get back to you. </p>
                        
                        <!-- Email Button -->
                        <div class="text-center mb-4">
                            <a href="https://mail.google.com/mail/u/0/?view=cm&fs=1&to=melodycantilloneypes@gmail.com" 
                            class="btn btn-primary btn-lg" 
                            target="_blank"
                            style="background-color: #ffc107; border-color: #ffc107; color: #000;">
                                Send Email via Gmail
                            </a>
                        </div>
                    </div>
        </div>
    </div>
</div>

@endsection
