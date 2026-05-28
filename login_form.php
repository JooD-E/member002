<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<title>html5 문서</title>
<link rel="stylesheet" href="css/resest.css">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/main.css">

<style>
    h1 {
        text-align: center;
        margin-top: 60px;
    }
    h1 a {
        text-decoration: none;
        color: #005088;
        font-weight: 900;
        font-size: 32px;
    }

    #login {
        width: 400px;
        margin: 40px auto 60px auto;
        padding: 40px;
        border: 1px solid #dddddd;
        border-radius: 10px;
        background-color: #ffffff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        box-sizing: border-box;
    }

    #login p {
        margin: 0 0 20px 0;
    }

    #login label {
        display: inline-block;
        width: 80px;
        font-weight: bold;
        color: #333333;
        vertical-align: middle;
    }

    #login input[type="text"],
    #login input[type="password"] {
        width: 210px;
        height: 35px;
        padding: 0 10px;
        border: 1px solid #cccccc;
        border-radius: 4px;
        vertical-align: middle;
        outline: none;
        font-size: 14px;
    }

    #login input[type="text"]:focus,
    #login input[type="password"]:focus {
        border-color: #005088;
    }

    .center {
        text-align: center;
        margin-top: 35px !important;
        margin-bottom: 0 !important;
    }

    .center input[type="submit"] {
        width: 120px;
        height: 42px;
        background-color: #005088;
        color: #ffffff;
        font-weight: bold;
        font-size: 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-right: 10px;
        vertical-align: top;
        transition: background-color 0.2s;
    }

    .center input[type="submit"]:hover {
        background-color: #003d66;
    }

    .center a {
        display: inline-block;
        width: 120px;
        height: 42px;
        line-height: 40px;
        background-color: #ffffff;
        color: #333333;
        text-decoration: none;
        font-weight: bold;
        font-size: 15px;
        border: 1px solid #cccccc;
        border-radius: 5px;
        box-sizing: border-box;
        vertical-align: top;
        transition: all 0.2s;
    }

    .center a:hover {
        background-color: #f4f5f7;
        border-color: #999999;
    }
</style>
</head>
<body>
    <h1><a href="main.html"> HOME </a></h1>
    <div id="login">
        <form name="member_form" method="post" action="login.php">
            <p>
                <label for="name">ID</label>
                <input type="text" id="name" name="id">
            </p>

            <p>
                <label for="pwd">password</label>
                <input type="password" id="pwd" name="pass">
            </p>

            <p class="center">
                <input type="submit" value="로그인">
                <a href="member_form.php">회원가입</a>
            </p>
        </form>
    </div>

</body>
</html>