<form method="POST" action="auth.php">
    <input type="text" name="username" placeholder="Username" required>
    <div style="position:relative;">
        <input type="password" id="pass" name="password" required>
        <i class="fa fa-eye" id="togglePass" style="position:absolute; right:10px; cursor:pointer;"></i>
    </div>
    <button type="submit">Login</button>
</form>

<script>
    document.getElementById('togglePass').addEventListener('click', function() {
        const p = document.getElementById('pass');
        p.type = (p.type === 'password') ? 'text' : 'password';
    });
</script>