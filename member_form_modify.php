<?
	session_start();
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<title>html5 문서</title>
<link rel="stylesheet" href="css/resest.css">

<script>
       function check_id()
   {
     window.open("check_id.php?id=" + document.member_form.id.value,
         "IDcheck",
          "left=200,top=200,width=200,height=60,scrollbars=no,resizable=yes");
   }

   function check_input()
   {

      if(!document.member_form.pass.value)
      {
        alert("비밀번호를 입력하세요");
        document.member_form.pass.focus();
        return;
      }

      if(!document.member_form.pass_confirm.value)
      {
        alert("비밀번호 확인을 입력하세요");
        document.member_form.pass_confirm.focus();
        return;
      }
      
      if(document.member_form.pass.value != document.member_form.pass_confirm.value)
      {
        alert("비밀번호가 일치하지 않습니다. \n다시 입력해주세요.")
        document.member_form.pass.focus();
        document.member_form.pass.select();
        return;
      }

      if(!document.member_form.name.value)
      {
        alert("이름을 입력하세요.");
        document.member_form.name.focus();
        return;
      }

      if(!document.member_form.hp.value)
      {
        alert("휴대폰 번호를 입력하세요.");
        document.member_form.hp.focus();
        return;
      }
      if(!document.member_form.email.value)
      {
        alert("이메일을 입력하세요.")
      }
      document.member_form.submit();

}

    function reset_form(){
        document.member_form.id.value = "";
        document.member_form.pass.value = "";
        document.member_form.pass_confirm.value = "";
        document.member_form.name.value = "";
        document.member_form.hp.value = "";
        document.member_form.email.value = "";

        document.member_form.id.focus();

        return;
    }


</script>

<style>
    #join_mem {
    width: 500px;
    margin: 60px auto;
    padding: 40px;
    border: 1px solid #dddddd;
    border-radius: 10px;
    background-color: #ffffff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    box-sizing: border-box;
    }

    #join_mem h2 {
        text-align: center;
        color: #005088;
        margin-top: 0;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid #005088;
    }

    #join1 ul {
        padding: 0;
        margin: 0;
    }

    #join1 ul li {
        list-style: none;
        margin-bottom: 20px;
    }

    #join1 ul label {
        display: inline-block;
        width: 120px;
        font-weight: bold;
        color: #333333;
        vertical-align: middle;
    }

    #join1 ul input[type="text"],
    #join1 ul input[type="password"],
    #join1 ul input[type="email"] {
        width: 250px;
        height: 35px;
        padding: 0 10px;
        border: 1px solid #cccccc;
        border-radius: 4px;
        font-size: 14px;
        vertical-align: middle;
        outline: none;
    }

    #join1 ul input:focus {
        border-color: #005088;
    }

    #button {
        text-align: center;
        margin-top: 40px;
    }

    #button img {
        border: none;
        cursor: pointer;
        vertical-align: middle;
        margin: 0 5px;
    }
</style>



</head>
<body>


<?php
    include "dbconn.php";
    mysqli_query($connect, 'set names utf8');
    $sql = "select * from mb1 where id = '$_SESSION[userid]'";
    $result = mysqli_query($connect,$sql);
    $row = mysqli_fetch_array($result);
    mysqli_close($connect);

?>

<div id="header">
    <? include "top_login2.php"; ?>
</div>
<h2>회원 정보 수정</h2>
<div id="join_mem">
    <h2>회원가입</h2>
    <form name="member_form" method="post" action="modify.php">
        <input type="hidden" name=id value=<?=$row['id']?>>
        <div id="form_join">
            <div id="join1">
                <ul>
                    <li>
                        <label for="a1">아이디</label>
                        <?= $row['id']?>
                    </li>

                    <li>
                        <label for="a2">비밀번호</label>
                        <input type="password" name="pass" id="a2" value="<?=$row['pass']?>">
                    </li>

                    <li>
                        <label for="a3">비밀번호 확인</label>
                        <input type="password" name="pass_confirm" id="a3" value="<?=$row['pass']?>">
                    </li>

                    <li>
                        <label for="a4">이름</label>
                        <input type="text" name="name" id="a4" value="<?=$row['name']?>">
                    </li>

                    <li>
                        <label for="a5">전화번호</label>
                        <input type="text" name="hp" id="a5" value="<?=$row['hp']?>">
                    </li>

                    <li>
                        <label for="a6">E-mail</label>
                        <input type="email" name="email" id="a6" value="<?=$row['email']?>">
                    </li>
                </ul>
            </div>
            
            
        </div>

        <div id="button">
                <a href="#">
                    <img src="image/button_save.gif" onclick="check_input()">
                </a>&nbsp;&nbsp;

                <a href="#">
                    <img src="image/button_reset.gif" onclick="reset_form()">
                </a>
            </div>
    </form>
</div>

</body>
</html>