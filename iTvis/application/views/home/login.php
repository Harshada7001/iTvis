   <style>
   
   .password-container {
    position: relative;
}

.password-toggle {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
}

.password-toggle i {
    font-size: 18px;
    color: #333;
}
</style>
   
    <section>
        <div class="login">
            <div class="container">
                <div class="row">

                    <div class="inn">
                        <div class="lhs">
                            <div class="tit">
                                <h2>Now <b>Find <br> your life partner</b> Easy and fast.</h2>
                            </div>
                            <div class="im">
                                <img src="images/login-couple.png" alt="">
                            </div>
                            <div class="log-bg">&nbsp;</div>
                        </div>
                        <div class="rhs">
                            <div>
                                <div class="form-tit">
                                    <h4>Start for free</h4>
                                    <h1>Sign in to Matrimony</h1>
                                    <p>Not a member? <a href="<?= base_url('home/index'); ?>">Sign up now</a></p>
                                </div>
                                   <div class="form-login">
                       <form action="<?php echo base_url('home/login_controller'); ?>" method="post">
        <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>
        <?php if ($this->session->flashdata('message')): ?>
            <?php echo $this->session->flashdata('message'); ?>
        <?php endif; ?>
        <div class="form-group">
            <label for="email" class="lb">Email:</label>
            <input type="email" class="form-control" id="email" placeholder="Enter email" name="uname" required>
        </div>
        <div class="form-group">
    <label for="password" class="lb">Password:</label>
    <div class="password-container">
        <input type="password" class="form-control" id="password" placeholder="Enter password" name="password" required>
        <span class="password-toggle" onclick="togglePassword()">
            <i class="fa fa-eye" id="toggle-icon"></i>
        </span>
    </div>
</div>
        <div class="form-group">
            <a href="<?php echo base_url('home/forgot'); ?>" class="forgot-password">Forgot password?</a>
        </div>
        <button type="submit" class="btn btn-primary">Sign in</button>
    </form>


                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
   
    <script>
    function togglePassword() {
        const passwordField = document.getElementById('password');
        const toggleIcon = document.getElementById('toggle-icon');
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>
