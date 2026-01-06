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

////////////////////////////////////////////////////////////.test-card{
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 6px 15px rgba(0,0,0,0.15);
    text-align:center;
}

.test-card h3{
    font-weight:bold;
}

.test-date{
    color:#777;
    margin:10px 0 20px;
}

/* BLUR BACKGROUND */
#blurOverlay{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    backdrop-filter: blur(6px);
    background:rgba(0,0,0,0.4);
    z-index:999;
}

/* MODAL */
#chapterModal{
    display:none;
    position:fixed;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    width:90%;
    max-width:600px;
    background:#fff;
    border-radius:15px;
    padding:30px;
    z-index:1000;
}

.close-btn{
    position:absolute;
    top:15px;
    right:20px;
    font-size:28px;
    cursor:pointer;
}

.chapter-list{
    margin-top:20px;
}

.chapter-list li{
    padding:10px;
    border-bottom:1px solid #eee;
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
    <h2 style="margin-bottom:20px;font-weight:bold;">Academic Test Session</h2>

<div class="row">
<?php for($i=1;$i<=10;$i++){ ?>
    <div class="col-md-4" style="margin-bottom:25px;">
        <div class="test-card">
            <h3>Test <?= $i ?></h3>
            <p class="test-date">15th of Every Month</p>
            <button class="btn btn-dark btn-block" onclick="openModal(<?= $i ?>)">
                Click Here
            </button>
        </div>
    </div>
<?php } ?>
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
<script>
function openModal(testNo){
    document.getElementById("modalTitle").innerText = "Test " + testNo + " Chapters";
    document.getElementById("blurOverlay").style.display = "block";
    document.getElementById("chapterModal").style.display = "block";
}

function closeModal(){
    document.getElementById("blurOverlay").style.display = "none";
    document.getElementById("chapterModal").style.display = "none";
}
</script>

<div id="blurOverlay"></div>

<div id="chapterModal">
    <span class="close-btn" onclick="closeModal()">&times;</span>
    <h2 id="modalTitle">Test</h2>
    <ul class="chapter-list">
        <li>Chapter 1</li>
        <li>Chapter 2</li>
        <li>Chapter 3</li>
        <li>Chapter 4</li>
        <li>Chapter 5</li>
    </ul>
</div>

</body>
