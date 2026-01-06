<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
body{
    margin:0;
    font-family:"Lato", sans-serif;
    background:#f4f6f9;
}

/* ================= DASHBOARD ================= */
.dashboard-wrapper{
    display:flex;
    gap:30px;
    padding:20px;
}

/* ================= MAIN CONTENT ================= */
.container{
    margin-top:40px;
    margin-left:0;
}

.box_container,.box_container2{
    display:flex;
    gap:40px;
    margin-bottom:40px;
}

.box1,.box2{
    display:flex;
    align-items:center;
    height:150px;
    width:330px;
    background:orange;
    border-radius:10px;
    padding:20px;
    cursor:pointer;
    box-shadow:0 4px 8px rgba(0,0,0,.15);
}

.inside_box_text{
    font-size:24px;
    margin-left:20px;
}

/* ================= TIMETABLE MODAL ================= */
.blur-overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    backdrop-filter:blur(6px);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:9999;
}

.timetable-box{
    width:90%;
    max-width:900px;
    height:85%;
    background:#fff;
    border-radius:12px;
    padding:20px;
    overflow:auto;
    position:relative;
}

.close-btn{
    position:absolute;
    top:15px;
    right:20px;
    font-size:22px;
    cursor:pointer;
    color:red;
}

.timetable-title{
    text-align:center;
    font-size:26px;
    font-weight:bold;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th, table td{
    border:1px solid #ddd;
    padding:12px;
    text-align:center;
}

table th{
    background:orange;
}
</style>
</head>

<body>

<!-- ================= DASHBOARD ================= -->
<div class="dashboard-wrapper">
<?php $this->load->view('layout/sidebar'); ?>
</div>

<!-- ================= MAIN CONTENT ================= -->
<div class="container">

    <div class="box_container">
        <div class="box1" onclick="openTimetable('9th')">
            <i class="fas fa-9" style="font-size:100px;"></i>
            <h2 class="inside_box_text">9th</h2>
        </div>

        <div class="box2" onclick="openTimetable('10th')">
            <i class="fas fa-bell" style="font-size:70px;"></i>
            <h2 class="inside_box_text">10th</h2>
        </div>
    </div>

    <div class="box_container2">
        <div class="box1" onclick="openTimetable('11th')">
            <i class="fa-solid fa-calendar-days" style="font-size:70px;"></i>
            <h2 class="inside_box_text">11th</h2>
        </div>

        <div class="box2" onclick="openTimetable('12th')">
            <i class="fas fa-chart-line" style="font-size:70px;"></i>
            <h2 class="inside_box_text">12th</h2>
        </div>
    </div>

</div>

<!-- ================= TIMETABLE MODAL ================= -->
<div class="blur-overlay" id="timetableModal">
    <div class="timetable-box">
        <span class="close-btn" onclick="closeTimetable()">✖</span>
        <div class="timetable-title" id="classTitle"></div>
        <div id="timetableContent"></div>
    </div>
</div>

<script>
function openTimetable(cls){
    document.getElementById("classTitle").innerText = cls + " Time Table";

    let data = {
        "9th":[
            ["Monday","9:00 - 10:30"],
            ["Tuesday","9:00 - 10:30"],
            ["Wednesday","9:00 - 10:30"],
            ["Thursday","9:00 - 10:30"],
            ["Friday","9:00 - 10:30"],
            ["Saturday","9:00 - 10:30"]
        ],
        "10th":[
            ["Monday","10:45 - 12:15"],
            ["Tuesday","10:45 - 12:15"],
            ["Wednesday","10:45 - 12:15"],
            ["Thursday","10:45 - 12:15"],
            ["Friday","10:45 - 12:15"],
            ["Saturday","10:45 - 12:15"]
        ],
        "11th":[
            ["Monday","1:00 - 2:30"],
            ["Tuesday","1:00 - 2:30"],
            ["Wednesday","1:00 - 2:30"],
            ["Thursday","1:00 - 2:30"],
            ["Friday","1:00 - 2:30"],
            ["Saturday","1:00 - 2:30"]
        ],
        "12th":[
            ["Monday","3:00 - 4:30"],
            ["Tuesday","3:00 - 4:30"],
            ["Wednesday","3:00 - 4:30"],
            ["Thursday","3:00 - 4:30"],
            ["Friday","3:00 - 4:30"],
            ["Saturday","3:00 - 4:30"]
        ]
    };

    let html = `<table><tr><th>Day</th><th>Time</th></tr>`;
    data[cls].forEach(row=>{
        html += `<tr><td>${row[0]}</td><td>${row[1]}</td></tr>`;
    });
    html += `</table>`;

    document.getElementById("timetableContent").innerHTML = html;
    document.getElementById("timetableModal").style.display = "flex";
}

function closeTimetable(){
    document.getElementById("timetableModal").style.display = "none";
}
</script>

<script>
fetch("<?= base_url('api/profile_data') ?>",{
    headers:{ "Authorization":"Bearer "+localStorage.getItem("token") }
})
.then(res=>res.json())
.then(data=>{
    if(!data.status){
        alert("Session expired");
        window.location.href="<?= base_url('login') ?>";
    }
});
</script>


</body>
