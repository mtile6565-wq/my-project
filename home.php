<!DOCTYPE html>
<html>
<head>
    <title>DMRH Pharmacy Management System</title>
    <style>
        body {
        background:linear-gradient(90deg, red, orange, yellow,#92dea4, #cedce6,#d32f2f, violet);}
        .container { display:flex; align-items:flex-start; padding-top:32px; }
        .left { width:26vw; min-width:180px; }
        .left img { width:96%; max-width:380px; 
}
        .right { flex:1; display:flex; flex-direction:column; align-items:center; 
        margin-left: -14vw;}
        .logo { width:180px; margin-bottom:12px; margin-top:6px;}
        .heading {
            font-family:Georgia; 
            font-size:1.3em; color:#273d8c; text-align:center; margin-bottom:18px;
            line-height:1.22em;
        }
        .buttons { display:flex; text-decoration: none; gap:32px; margin-top:5px; margin-bottom:24px;}
        .btn {
            text-decoration: none;
            font-size:1.1em; font-weight:600; padding:18px 32px;
             border-radius:26px; 
             transition:.2s;
            display:inline-block; box-shadow:0 2px 8px #bbb3;
        }
        .btn-login { background:#045ad3; color:#fff; }
        .btn-login:hover { background:#266fee; }
        .btn-about { background:#e4ba0b; color:#252d22; }
        .btn-about:hover { background:#fff2b2; color:#402c06; }
        .info {margin-bottom:10;
            font-size:1.08em; color:#5a255c; background:#d6e7e9;
            border-radius:6px; padding:12px 22px; text-align:center;
             font-family:Georgia;
        }
        @media (max-width:700px) {
            .container {flex-direction:column;align-items:center;}
            .left{width:80vw;min-width:110px;}
            .right{margin-left:0;}
            .logo{width:100px;}
            .buttons{flex-direction:column;gap:11px;}
        }
    </style>
</head>
<body>
<div class="container">
    <div class="left">
        <img src="/pharmacy_db/i.jpg" alt="Hospital photo">
    </div>
    <div class="right">
        <img src="/pharmacy_db/l2.jpg" class="logo" alt="Hospital Logo">
        <div class="heading">
            Welcome to DMCSH-Pharmacy Management System Website Home page<br>
              This web are Efficient, Accurate, Transparent<br>
                Empowering patient safety & service quality.
        </div>
        <div class="buttons">
            
            <a href="login.php" class="btn btn-login">Login</a>
         <a href="/pharmacy_db/about.php" class="btn btn-about">About us</a>
        </div>
        <div class="info"> 
            <h4>
            This is an official website about DMCSH Pharmacy Management System.<br>
            Developed by 2018 EC 3rd year HI students.</h4> 
        <h5>on our hospital pharmacy managment staffe are one of  the core to improve   <br> 
           the effectivness of the productivity and enhancment health status .
           </h5>
        </div>
    </div>
</div>
</body>
</html>