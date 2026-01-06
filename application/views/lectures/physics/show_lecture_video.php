

<style>
body{
    margin:0;
    font-family:"Lato", sans-serif;
    background:#f4f6f9;
}

/* ================= DASHBOARD WRAPPER (NEW) ================= */
.dashboard-wrapper{
    display:flex;
    gap:30px;
    padding:20px;
    align-items:flex-start;
}

/* ================= MAIN CONTENT ================= */
.container{
    margin-top:40px;
    margin-left:0; /* 👈 remove left gap */
    flex:1;        /* 👈 remaining space le */
}
.main-content{
    flex:1;
    width:100%;
    margin: left 100px;
}
/* BOX ROWS */
.box_container,
.box_container2,
.box_container3{
    display:flex;
    gap:40px;
    margin-bottom:40px;
    flex-wrap:nowrap;
    justify-content:space-between;
}

/* DASHBOARD BOXES */
.box1,.box2,.box3{
    display:flex;
    align-items:center;
    height:150px;
    width:330px;
    background-color:orange;
    border-radius:10px;
    padding:20px;
    color:black;
    box-shadow:0 4px 8px rgba(0,0,0,.15);
    
}

.inside_box_text{
    font-size:24px;
    margin-left:20px;
    font-family:Arial, Helvetica, sans-serif;
}

/* ================= SIDE PROFILE BOX ================= */
.side-box-container{
    width:260px;
    height:520px;
    background:#ffffff;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
    padding:20px;
    flex-shrink:0;
}

/* PROFILE IMAGE */
.profile-img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    display:block;
    margin:0 auto 15px;
    border:3px solid orange;
}

.profile-name{
    text-align:center;
    font-size:20px;
    font-weight:bold;
    margin-bottom:5px;
}

.profile-designation{
    text-align:center;
    color:#555;
    font-size:14px;
    margin-bottom:10px;
}

.profile-info{
    font-size:14px;
    margin:8px 0;
    color:#333;
}

.profile-info i{
    width:20px;
    color:orange;
}

/* WELCOME */
.welcome-text{
    margin-top:20px;
    background:#fff7e6;
    padding:12px;
    border-radius:8px;
    text-align:center;
    font-weight:600;
}

/* ================= LECTURE HEADING ================= */
.lecture-heading{
    font-size:26px;
    font-weight:700;
    margin-bottom:25px;
    position:relative;
    display:inline-block;
}

.lecture-heading:after,
.lecture-heading:before{
    content:"";
    position:absolute;
    left:0;
    height:3px;
    background:orange;
}

.lecture-heading:after{
    width:100%;
    bottom:-8px;
}

.lecture-heading:before{
    width:60%;
    bottom:-14px;
}

/* ================= LECTURE CARD ================= */
.lecture-card{
    background:#fff;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
    padding:15px;
    margin-bottom:30px;
}

.lecture-video{
    width:100%;
    height:180px;
    border-radius:8px;
    margin-bottom:12px;
}

.lecture-info{
    font-size:14px;
    color:#444;
    margin-bottom:6px;
}

.lecture-info strong{
    color:#000;
}
.section-title{
    position:relative;
    text-align:center;
    margin:30px 0 40px;
}

.section-title span{
    font-size:26px;
    font-weight:700;
    padding:0 20px;
    background:#f4f6f9; /* body background */
    position:relative;
    z-index:2;
}

/* first line */
.section-title:before{
    content:"";
    position:absolute;
    top:50%;
    left:0;
    width:100%;
    height:3px;
    background:orange;
    transform:translateY(-50%);
}

/* second line */
.section-title:after{
    content:"";
    position:absolute;
    top:58%;
    left:10%;
    width:80%;
    height:3px;
    background:orange;
}

/* ================= RESPONSIVE ================= */

/* RESPONSIVE */
@media(max-width:992px){
    .dashboard-wrapper{
        flex-direction:column;
    }
    .side-box-container{
        width:100%;
        height:auto;
    }
}
</style>

<body>

<!-- ================= DASHBOARD WRAPPER ================= -->
<div class="dashboard-wrapper">
    <?php $this->load->view('layout/sidebar'); ?>
    </div>

    <!-- ================= MAIN CONTENT ================= -->
    <div class="container">

        <div class="box_container">

         <div class="panel panel-danger">
<div class="panel-body">
        <div class="row">
<div class="section-title">
    <span>Physics Lectures</span>
</div>
            <!-- CARD 1 -->
            <div class="col-md-4 col-sm-6">
                <div class="lecture-card">
                    <video class="lecture-video" controls>
                        <source src="<?= base_url('assets/videos/physics1.mp4') ?>" type="video/mp4">
                    </video>
                    <div class="lecture-info"><strong>Lecture No:</strong> 1</div>
                    <div class="lecture-info"><strong>Date:</strong> 05 Jan 2026</div>
                    <div class="lecture-info"><strong>Day:</strong> Monday</div>
                    <div class="lecture-info"><strong>Chapter:</strong> Motion (Chapter 1)</div>
                </div>
            </div>

            <!-- CARD 2 -->
            <div class="col-md-4 col-sm-6">
                <div class="lecture-card">
                    <video class="lecture-video" controls>
<source src="<?= base_url('assets/videos/physics.avi') ?>" type="video/x-msvideo">
                    </video>
                    <div class="lecture-info"><strong>Lecture No:</strong> 2</div>
                    <div class="lecture-info"><strong>Date:</strong> 06 Jan 2026</div>
                    <div class="lecture-info"><strong>Day:</strong> Tuesday</div>
                    <div class="lecture-info"><strong>Chapter:</strong> Laws of Motion</div>
                </div>
            </div>

            <!-- CARD 3 -->
            <div class="col-md-4 col-sm-6">
                <div class="lecture-card">
                    <video class="lecture-video" controls>
                        <source src="<?= base_url('assets/videos/physics3.mp4') ?>" type="video/mp4">
                    </video>
                    <div class="lecture-info"><strong>Lecture No:</strong> 3</div>
                    <div class="lecture-info"><strong>Date:</strong> 07 Jan 2026</div>
                    <div class="lecture-info"><strong>Day:</strong> Wednesday</div>
                    <div class="lecture-info"><strong>Chapter:</strong> Work & Energy</div>
                </div>
            </div>

          
        </div>

 </div>
</div>

    </div>
</div>

<script>
fetch("<?= base_url('api/profile_data') ?>", {
    headers:{
        "Authorization":"Bearer " + localStorage.getItem("token")
    }
})
.then(res => res.json())
.then(data => {
    if(!data.status){
        alert("Session expired");
        window.location.href = "<?= base_url('login') ?>";
    }
});
</script>

</body>
