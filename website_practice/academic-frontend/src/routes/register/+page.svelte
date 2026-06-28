<script>
    let username = $state('');
    let password = $state('');
    let message = $state('');
    let email = $state('');
    let user_number = $state('');
    let role = $state('');

    async function handleRegistration(event) {
        event.preventDefault();

        const response = await fetch('http://localhost/website_practice/register.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `username=${username}&password=${password}&user_number=${user_number}&role=${role}&email=${email}`
        });

        const data = await response.json();
        message = data.message;
    }
</script>

<form onsubmit={handleRegistration}>
   <label>
        Email
        <input type="text" bind:value={email}>
    </label>
      <label>
    Role
    <select bind:value={role}>
        <option value="">Select role</option>
        <option value="student">Student</option>
        <option value="professor">Professor</option>
    </select>
        </label>
        <label>
        School ID Number
        <input type="number" bind:value={user_number}>
    </label>
    <label>
        Username
        <input type="text" bind:value={username}>
    </label>
    <label>
        Password
        <input type="password" bind:value={password}>
    </label>
 
    <button type="submit">Register</button>
</form>

<p>{message}</p>