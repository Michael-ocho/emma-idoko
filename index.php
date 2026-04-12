<?php
    include 'includes/header.php' 
?>

<div class="container">
    <h1>Hi! I Am Emmanuel Idoko  </h1>
    <img src="images/face.png" alt="image here" width="300px" style='margin-left: 10%;'>
</div>

<hr style='margin-top:2px;'>

<div class="container2">
    <div class='services2'>
        <h1 class='awesome' align='center' style='color: rgb(26, 26, 63);'>My <br> Awesome<br> <span style='color:orangered'>Services</span></h1>
        <h1 class='awesome2' align='center'><span style='color:white;'>My Awesome</span> <span style='color:orangered'>Services</span></h1>

    </div>

    <div class='services'>
        <div class='graphics'>
            <h2 align='center' style='color: rgb(26, 26, 63);'>Graphics Design</h2> <br>
            <p>I am a Diligent and enthusiastic Graphic Designer with excellent project design abilities 
                and innovative creative thinking. Able to multitask with end result of bringing many 
                graphic design projects to completion with accuracy, efficiency, and consistently meeting deadlines.
            </p>
        </div>
        <div class='rigging' >
            <h2 align='center' style='color: rgb(26, 26, 63);'>Animator / Toonboom Rigger</h2> <br>
            <p>
                As a character Rigger, i create digital skeletons for 3D characters to enable realistic movement and animation, 
                requiring technical expertise in software like maya or blender.
                My skills in rigging, skinning, and animation can be applied in various industries, including film, 
                gaming, and animation production.
            </p>
        </div>
    </div>
</div>

<hr>
<h1 align='center' style='margin-top:5px; color: rgb(26, 26, 63);'>RECENT PROJECTS</h1>
<hr>

<h2 align='center' style='margin-top:5px; color: rgb(26, 26, 63);'>(Toonboom Rigging)</h2>

<?php
    $videos = [
        'images/rig/ALEKU SALAMA_065439.mp4',
        'images/rig/Charles_360_Rig_Demo_Toon_Boom_Harmony_22.mp4',
        'images/rig/GRAND_MA RIG.mp4',
        'images/rig/I.K RIG WITH MASTER CONTROLLERS_102755.mp4'
    ]
?>

<div class="array">
    <?php foreach($videos as $video): ?>
        <a href="<?= $video; ?>" target="_self">
            <video src="<?= $video; ?>" alt="video here" controls>
        </a>
    <?php endforeach ?>
</div>

<h2 align='center' id="flier" style='color: rgb(26, 26, 63);'>(Fliers)</h2>

<?php
    $fliers = [
        'images/flier/flier (1).jpg',
        'images/flier/flier (2).jpg',
        'images/flier/flier (3).jpg',
        'images/flier/flier (4).jpg',
        'images/flier/flier (5).jpg',
        'images/flier/flier (6).jpg',
        'images/flier/flier (7).jpg',
        'images/flier/flier (8).jpg',
        'images/flier/flier (9).jpg',
        'images/flier/flier (10).jpg'
    ]
?>
<div class="array">
    <?php foreach($fliers as $fliers): ?>
        <a href="<?= $fliers; ?>">
            <img src="<?= $fliers; ?>" alt="image here">
        </a>
    <?php endforeach ?>
</div>

<hr>

<h2 align='center' style='margin-top:5px; color: rgb(26, 26, 63);'>(Logos)</h2>
<?php
    $logos = [
        'images/logo/logo (1).jpg',
        'images/logo/logo (2).jpg',
        'images/logo/logo (3).jpg',
        'images/logo/logo (4).jpg',
        'images/logo/logo (5).jpg',
        'images/logo/logo (6).jpg',
        'images/logo/logo (7).jpg',
    ]
?>

<div class="array">
    <?php
        foreach($logos as $logo): ?>
        <a href="<?= $logo; ?>">
            <img src="<?= $logo; ?>" alt="image here">
        </a>

    <?php endforeach ?>
</div>

<div class='contact'>
    <h3> Ready To Get Started?</h3>
    <h1> Ready To Get Started?</h1>
    <a href="">
        <button style="color: white;">Contact Me <i class="fa-brands fa-whatsapp"></i></button>

    </a>

</div>
</body>
</html>