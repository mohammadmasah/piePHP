
<section>
    <h1>Log In</h1>
    <form action="<?= BASE_URI ?>/login" method="post">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>
        <button type="submit">Log In</button>
    </form>
</section>