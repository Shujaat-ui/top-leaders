  <!-- SIDEBAR -->

 
   <style>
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
    <div class="side-box-container">

        <img src="https://via.placeholder.com/150" class="profile-img">

        <div class="profile-name">Shujaat Ali</div>
        <div class="profile-designation">Senior Faculty</div>

        <div class="profile-info">
            <i class="fas fa-school"></i> ABC Public School
        </div>

        <div class="profile-info">
            <i class="fas fa-chalkboard-teacher"></i> Class 12
        </div>

        <div class="profile-info">
            <i class="fas fa-id-badge"></i> Physics Department
        </div>

        <div class="welcome-text">
            👋 Welcome Back, Shujaat!
        </div>