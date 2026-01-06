<?php include "includes/header.php"; ?>

<div class="container">
    <div class="card">
        <h2>User Registration</h2>

        <form method="post">
            <input name="first_name" placeholder="First Name" required>
            <input name="last_name" placeholder="Last Name" required>
            <select name="sex">
                <option>Male</option>
                <option>Female</option>
            </select>
            <input name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input name="phone" placeholder="Phone">
            <input type="email" name="email" placeholder="Email">
            <button name="register">Register</button>
        </form>

    </div>
</div>

<?php include "includes/footer.php"; ?>
