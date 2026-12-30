<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Form</title>
</head>
<body>
    <h1>Buat Account Baru!</h1>
    <h3>Sign Up Form</h3>

    <form action="{{ route('welcome') }}" method="post">
        @csrf

        <p><label for="first_name">First name:</label></p>
        <input type="text" id="first_name" name="first_name">

        <p><label for="last_name">Last name:</label></p>
        <input type="text" id="last_name" name="last_name">

        <p>Gender:</p>
        <input type="radio" id="male" name="gender" value="male">
        <label for="male">Male</label><br>
        <input type="radio" id="female" name="gender" value="female">
        <label for="female">Female</label><br>
        <input type="radio" id="gender_other" name="gender" value="other">
        <label for="gender_other">Other</label>

        <p><label for="nationality">Nationality:</label></p>
        <select id="nationality" name="nationality">
            <option value="indonesian">Indonesian</option>
            <option value="malaysian">Malaysian</option>
            <option value="singaporean">Singaporean</option>
            <option value="australian">Australian</option>
        </select>

        <p>Language Spoken:</p>
        <input type="checkbox" id="indonesia" name="language[]" value="indonesia">
        <label for="indonesia">Bahasa Indonesia</label><br>
        <input type="checkbox" id="english" name="language[]" value="english">
        <label for="english">English</label><br>
        <input type="checkbox" id="language_other" name="language[]" value="other">
        <label for="language_other">Other</label>

        <p><label for="bio">Bio:</label></p>
        <textarea id="bio" name="bio" cols="30" rows="10"></textarea><br>

        <input type="submit" value="Sign Up">
    </form>
</body>
</html>
