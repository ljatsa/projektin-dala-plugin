<?php
/*
Plugin Name: Lisetti teateriba
Description: projektinädal on huvitav
Version: 1.0
Author: Lisett-Rosette Jätsa
*/

add_action('admin_menu', function() {
    add_menu_page(
        'Teateriba',
        'Lisetti Teateriba',
        'manage_options',
        'teateriba',
        'teateriba_admin_page'
    );
});

function teateriba_admin_page() {
    if (isset($_POST['save'])) {
        update_option('tb_text', $_POST['text']);
        update_option('tb_bg', $_POST['bg']);
        update_option('tb_color', $_POST['color']);
        echo "<p>Salvestatud!</p>";
    }

    $text = get_option('tb_text', 'Tere!');
    $bg = get_option('tb_bg', '#000');
    $color = get_option('tb_color', '#fff');

    echo "
    <h2>Teateriba seadistus</h2>
    <form method='POST'>
        Tekst: <input name='text' value='$text'><br><br>
        Taustavärv: <input name='bg' value='$bg'><br><br>
        Tekstivärv: <input name='color' value='$color'><br><br>
        <button name='save'>Salvesta</button>
    </form>
    ";
}

add_action('wp_head', function() {
    $text = get_option('tb_text', '');
    $bg = get_option('tb_bg', '#000');
    $color = get_option('tb_color', '#fff');

    if ($text) {
        echo "
        <div style='
            position:fixed;
            top:0;
            left:0;
            width:100%;
            background:$bg;
            color:$color;
            text-align:center;
            padding:10px;
            z-index:9999;
        '>
        $text
        </div>
        ";
    }
});

