<!-- Bootstrap & Font Awesome -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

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
            <a href="<?php echo base_url('Web/show_lecture'); ?>" style="text-decoration:none"> 
                <div class="box1">
                    <i class="fas fa-video-camera" style="font-size:70px;"></i> 
                    <h2 class="inside_box_text">Lectures</h2>
                </div>
            </a>

            <a href="<?php echo base_url('Web/notice'); ?>" style="text-decoration:none"> 
                <div class="box2">
                    <i class="fas fa-bell" style="font-size:70px;"></i> 
                    <h2 class="inside_box_text">Notice & Circular</h2>
                </div>
            </a>

            <a href="<?php echo base_url('Web/notes'); ?>" style="text-decoration:none"> 
                <div class="box3">
                    <i class="fa-solid fa-file-lines" style="font-size:70px;"></i>
                    <h2 class="inside_box_text">Notes & Study Material</h2>
                </div>
            </a>

        </div>

        <div class="box_container2">
            <a href="<?php echo base_url('Web/timetable'); ?>" style="text-decoration:none"> 
                <div class="box1">
                    <i class="fa-solid fa-calendar-days" style="font-size:70px;"></i>
                    <h2 class="inside_box_text">Time-table</h2>
                </div>
            </a>

            <a href="<?php echo base_url('Frontview/show_performance'); ?>" style="text-decoration:none"> 
                <div class="box2">
                    <i class="fas fa-chart-line" style="font-size:70px;"></i>
                    <h2 class="inside_box_text">Performance</h2>
                </div>
            </a>

            <a href="<?php echo base_url('Web/show_test'); ?>" style="text-decoration:none"> 
                <div class="box3">
                    <i class="fas fa-eye" style="font-size:70px;"></i>
                    <h2 class="inside_box_text">Test-Session</h2>
                </div>
            </a>
        </div>

        <div class="box_container3">
            <a href="<?php echo base_url('Web/show_chat'); ?>" style="text-decoration:none"> 
                <div class="box3">
                    <i class="fas fa-message" style="font-size:70px;"></i>
                    <h2 class="inside_box_text">Chat</h2>
                </div>
            </a>

            <a href="<?php echo base_url('Web/show_feedback'); ?>" style="text-decoration:none"> 
                <div class="box2">
                    <i class="fas fa-balance-scale" style="font-size:70px;"></i>
                    <h2 class="inside_box_text">Feedback</h2>
                </div>
            </a>

            <a href="<?php echo base_url('Frontview/promotion'); ?>" style="text-decoration:none"> 
                <div class="box1">
                    <i class="fas fa-user-graduate" style="font-size:70px;"></i>
                    <h2 class="inside_box_text">Profile</h2>
                </div>
            </a>
        </div>

    </div>
    <div class="dashboard-wrapper">
    <?php $this->load->view('layout/sidebar'); ?>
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
