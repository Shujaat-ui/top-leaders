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

/* ===== TEST SESSION BUTTONS ===== */
.test-buttons{
    display:flex;
    gap:40px;
    justify-content:center;
    margin-top:50px;
    flex-wrap:wrap;
}

.test-btn{
    width:320px;
    height:180px;
    border-radius:14px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-decoration:none;
    color:#fff;
    font-size:28px;
    font-weight:700;
    box-shadow:0 6px 15px rgba(0,0,0,0.25);
    transition:all .3s ease;
}

.test-btn i{
    font-size:60px;
    margin-bottom:10px;
}

.test-btn:hover{
    transform:translateY(-8px);
    box-shadow:0 12px 25px rgba(0,0,0,0.35);
    text-decoration:none;
    color:#fff;
}

/* COLORS */
.academic{
    background:linear-gradient(135deg,#ff9800,#ff5722);
}

.entrance{
    background:linear-gradient(135deg,#3f51b5,#2196f3);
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
      <div class="test-buttons">

    <!-- Academic -->
    <a href="<?= base_url('Web/show_academic') ?>" class="test-btn academic">
    <i class="fa fa-book"></i>
    Academic
</a>

<!-- NEET / IIT -->
<a href="<?= base_url('Web/show_entrance') ?>" class="test-btn entrance">
    <i class="fa fa-graduation-cap"></i>
    NEET / IIT Entrance
</a>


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
