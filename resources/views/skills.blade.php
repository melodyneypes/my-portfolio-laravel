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
h1, h2{
    font-size: 50px;
    font-weight: bold;
    text-align: center;
    font-family: 'myHand', sans-serif;
}
@font-face {
  font-family: 'myHand';
  src: url(css/fonts/KatherineHandwriting-rg2vB.ttf);
}
.skills, .tools {
    margin-left: 100px;
    font-family: 'myHand', sans-serif;
    font-weight: semi-bold;
    font-size: 30px;
    text-align: center;
}
.logo{
    height: auto;
    width: 100px;
}
.logo-il, .logo-vs{
    height: 50px;
}
.container-1{
    background-color: wheat;
    border-bottom: solid 8px rgb(228, 167, 1);
    box-shadow: 0 10px 2px -2px rgba(0, 0, 0, 0.38);
}
.container{
    background-image: url(images/bg-skills.png); ;
    padding: 5px;
    margin: 5px;
}
</style>

@extends('layout')

@section('content')
<img src="{{ asset('images/skills-banner.png') }}" alt="Portfolio" id="banner">
<br> <br>
<div class="container-1">
    <div class="container">
    <h1 class="mt-5" style="font-weight: bold;">Skills</h1>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card-body" id="header-body">
                    <div class="row align-items-center">
                        <div class="col-md-7 text-start" id="hello">
                           <h1 style="font-weight: bold;">Skills And Abilities</h1>
                            <h2 style="font-weight: bold;">Technical Skills</h2>
                            <ul>
                                <li>Data Entry</li>
                                <li>C & C++ (Basic)</li>
                                <li>Java (Intermediate)</li>
                                <li>HTML (Intermediate)</li>
                                <li>CSS (Intermediate)</li>
                                <li>Bootstrap (Intermediate)</li>
                                <li>PHP (Basic)</li>
                                <li>Laravel (Basic)</li>
                                <li>UI Design</li>
                                <li>Graphic Design</li>
                                <li>Thumbnail Design</li> 
                                <li>Web Design</li>
                                <li>Prototyping</li>
                            </ul>
                            
                            <h2 style="font-weight: bold;">Soft Skills</h2>
                            <ul>
                                <li>Time Management</li>
                                <li>Attention to Detail</li>
                                <li>Communication (English, Tagalog)</li>
                                <li>Problem Solving</li>
                                <li>Adaptability</li>
                                <li>Teamwork</li>
                                <li>Creativity</li>
                                <li>Critical Thinking</li>
                                <li>Willingness to Learn</li>
                            </ul>
                        </div>

                        <div class="col-md-4 text-center">
                            <img src="{{ asset('images/ho.png') }}" alt="Profile" style="max-height: 800px;">
                        </div>

                    </div>
                <br> <br> 
                </div>
            </div>

        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="row align-items-center">
                    <div class="col-md-7 text-center">
                            <div class="tools">
                                <h1 style="font-weight: bold; align-items: center;" >Tools Proficiency</h1>
                                <img src="{{ asset('images/tools-img/ms-office.png') }}" alt="MS" class="logo">
                                <img src="{{ asset('images/tools-img/google-workspace.png') }}" alt="Google Workspace" class="logo">
                                <img src="{{ asset('images/tools-img/canva.png') }}" alt="Canva" class="logo">
                                <img src="{{ asset('images/tools-img/ps.png') }}" alt="Photoshop" class="logo">
                                <img src="{{ asset('images/tools-img/il.png') }}" alt="Illustrator" class="logo-il">
                                <img src="{{ asset('images/tools-img/cc.png') }}" alt="CapCut" class="logo">
                                <img src="{{ asset('images/tools-img/figma.png') }}" alt="Figma" class="logo">
                                <img src="{{ asset('images/tools-img/vs.png') }}" alt="Visual Studio Code" class="logo-vs">
                            </div>
                    </div>
                        
                    <div class="col-md-5 justified-text">
                            <ul>
                                <li>MS Office (Word, Excel, PowerPoint, Access)</li>
                                <li>Google Workspace (Docs, Sheets)</li>
                                <li>Canva</li>
                                <li>Adobe Photoshop (Intermediate)</li>
                                <li>Adobe Illustrator (Basic)</li>
                                <li>CapCut</li>
                                <li>Figma (Intermediate)</li>
                                <li>Visual Studio Code (HTML, CSS, Bootstrap, PHP, Laravel)</li>
                            </ul>
                    </div>
                </div>   <br><br> <br>        
            </div>
        </div>
    </div>    
</div>

@endsection
