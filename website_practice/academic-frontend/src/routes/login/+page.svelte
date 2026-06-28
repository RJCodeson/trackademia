<script>
    let username = $state('');
    let password = $state('');
    let message = $state('');

    async function handleLogin(event) {
        event.preventDefault();

        const response = await fetch('http://localhost/website_practice/login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `username=${username}&password=${password}`
        });

        const data = await response.json();
        message = data.message;
    }
</script>

<form onsubmit={handleLogin}>
    <label>
        Username
        <input type="text" bind:value={username}>
    </label>
    <label>
        Password
        <input type="password" bind:value={password}>
    </label>
    <button type="submit">Log in</button>
    
</form>

<p>{message}</p>