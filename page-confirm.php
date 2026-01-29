<?php get_header(); ?>
<main class="main">
    
        <div class="confirm__wrap">
            <h2 class="confirm__wrap--title">入力内容確認</h2>
            <?php
              $type = $_GET['type'];

              if ($type === 'top') {
                echo do_shortcode('[contact-form-7 id="5608568" title="コンタクトフォーム top-確認画面"]');
              } elseif ($type === 'bottom') {
                echo do_shortcode('[contact-form-7 id="4d633fa" title="コンタクトフォーム bottom-確認画面"]');
              } else {
                echo '<p>フォームが正しく読み込まれていません。</p>';
              }
            ?>
        </div>
</main>

<?php get_footer(); ?>