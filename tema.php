<?php
function head_setup($title,$dir_check,$background)     // Priority things like title of the site, character language handled here.//
{
    echo 
    '<head>
    <title>'.$title.'</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link href="'.$dir_check.'layout/styles/layout.css" rel="stylesheet" type="text/css" media="all">
    <style>
        body {background-image: url('.$background.'); background-repeat: no-repeat; background-size: 100% 100%; background-attachment: fixed;}
    </style>
    </head>';
}

function header_part($page,$domain_name,$dir_check)                    // Front face of the site. Includes the menu. //
{
    echo
    '<body class="'.$page.'">
    <header id="header">
        <h1><a href="index.php">'.$domain_name.'</a></h1>
        <nav id="main_nav">
            <ul class="clearfix">
                <li><a href="'.$dir_check.'index.php">Home</a></li>
                <li><a>Categories</a>
                    <ul>
                        <li><a href="'.$dir_check.'pages/Show_Category.php?id=Action">Action</a></li>
                        <li><a href="'.$dir_check.'pages/Show_Category.php?id=Puzzle">Puzzle</a></li>
                        <li><a href="'.$dir_check.'pages/Show_Category.php?id=Horror">Horror</a></li>
                    </ul>
                </li>
                <li><a href="'.$dir_check.'pages/Announcements.php">Announcements</a></li>
                <li><a href="'.$dir_check.'pages/Contacts.php">Contacts</a></li>
                <li><a href="'.$dir_check.'pages/About.php">About</a></li>
            </ul>
            <div id="searchform">
                <form action="'.$dir_check.'pages/Search.php" method="GET">
                    <input type="text" name="search" placeholder="Enter search term&hellip;">
                    <button class="btn_search" type="submit">&#128269;</button>
                </form>
            </div>
        </nav>
    </header>';
}

function footer_part($company_name)                   // Footer of the site takes place here. Must be happen last. //
{
    echo
    '<footer>
    <section>
        <div>
            <h4>'.$company_name.'</h4>
            <p>Site yazmak baya zormuş.</p>
        </div>
    </section>
</footer>
</body>';
}
?>