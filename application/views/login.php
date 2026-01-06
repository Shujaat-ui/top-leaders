<div class="container" style="max-width:450px; margin-top:120px;">
    <div class="card shadow">
        <div class="card-body p-4">

            <div class="text-center mb-4">
                <h2 class="fw-bold">Welcome</h2>
                <h4>To</h4>
                <h1 class="fw-bold fst-italic text-warning">TOP Leaders</h1>
            </div>

            <h4 class="text-center mb-3">Login</h4>

            <div id="errorBox" class="alert alert-danger d-none"></div>

            <!-- ❌ action hata diya -->
            <form id="loginForm">

                <div class="mb-3">
                    <input type="text"
                           id="email"
                           class="form-control"
                           placeholder="Email / Username"
                           required>
                </div>

                <div class="mb-3">
                    <input type="password"
                           id="password"
                           class="form-control"
                           placeholder="Password"
                           required>
                </div>

                <button type="submit"
                        class="btn btn-dark w-100 py-2">
                    Login
                </button>

            </form>

            <div class="text-center mt-3">
                Not registered?
                <a href="<?= site_url('signup') ?>" class="text-primary">Sign Up</a>
            </div>

        </div>
    </div>
</div>
<script>
document.getElementById("loginForm").addEventListener("submit", function(e){
    e.preventDefault();

    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
    const errorBox = document.getElementById("errorBox");

    fetch("<?= base_url('api/login') ?>", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, password })
    })
    .then(res => res.json())
    .then(data => {

        if (!data.status) {
            errorBox.classList.remove("d-none");
            errorBox.innerText = data.message;
            return;
        }

        // 🔐 JWT store
        localStorage.setItem("token", data.token);

        // 🧠 PHP SESSION create
        fetch("<?= base_url('set-session') ?>", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ user: data.user })
        })
        .then(res => res.json())
        .then(sess => {
            if (sess.status) {
                window.location.href = "<?= base_url('dashboard') ?>";
            }
        });

    })
    .catch(() => {
        errorBox.classList.remove("d-none");
        errorBox.innerText = "Server error, try again.";
    });
});
</script>
