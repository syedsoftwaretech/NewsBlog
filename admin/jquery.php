<html>
    <head>
        <title>learning jquery</title>
    </head>
    <style>
        body{
            background-color: silver;
        }
        .five{
            length : 200px;
            width : 300 px;
            border : solid 5px red;
            background-color: orange;
        }
    </style>
<body>
    <div class="five">
    <h1>
        we are starting jquery languagesn publishing and graphic design, Lorem ipsum is a 
        placeholder text commonly used to demonstrate the visual form of a document or a typeface without
        relying on meaningful content. Lorem ipsum may be used as a placeholder before final copy is available.
    </h1>
    </div>
     <h2 id="one">Syed</h2>
     <h2 id="two">Amjad</h2>
     <h2 id="three">Ali</h2>
     <h2 id="four">shah</h2>
     <script src ="js/jquery.js"></script>
        <script>
         $(document).ready(function(){
            $("#three").css("border","2px solid red");
            $("#one").css("border","2px solid green");

            $(".five").click(function(){
                $(".five").css("background-color","blue");
            });

            $(".five").dblclick(function(){
                $(".five").css("background-color","red");
            });

            $(".five").contextmenu(function(){
                $(".five").css("background-color","green");
            });

            $(".five").mouseenter(function(){
                $(".five").css("background-color","white");
            });

            $(".five").mouseleave(function(){
                $(".five").css("background-color","black");
            });

            $("body").keypress(function(){
                $(this).css("background-color","white");
            });

            $("body").keydown(function(){
                $(this).css("background-color","black");
            });
            $("body").keyup(function(){
                $(this).css("background-color","orange");
            });
         });
     </script>
</body>
</html>
