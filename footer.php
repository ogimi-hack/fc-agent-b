</main>
        <!-- ------------------------------------
        フッター
        ------------------------------------- -->
        <footer class="footer">
            <div class="footer__inner">
                <div class="footer__left">
                    <div class="footer__inner--logo">
                        <a href="<?php echo esc_url(home_url()); ?>">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/footer-logo.png" alt="フッターロゴ">
                        </a>
                    </div>
                    <div class="footer-link__wrap">
                        <a href="https://b.fc-agent.jp/terms/" class="footer-link" target="_blank">
                            <p class="footer-link__text">利用規約</p>
                        </a>
                        <div class="footer-link__line pc-only"></div>
                        <a href="https://b.fc-agent.jp/privacy/" class="footer-link" target="_blank">
                            <p class="footer-link__text">プライバシーポリシー</p>
                        </a>
                        <div class="footer-link__line pc-only"></div>
                        <a href="https://lead-fc.com/" target="_blank" class="footer-link">
                            <p class="footer-link__text">【運営会社】株式会社LeadFC</p>
                        </a>
                        <div class="footer-link__line pc-only"></div>
                        <a href="https://fc-agent.jp/" target="_blank" class="footer-link">
                            <p class="footer-link__text">【toC】FC Agent</p>
                        </a>
                    </div>
                </div>
                <div class="footer__right">
                    <small class="copy">©2025 FC Agent B Inc.</small>
                </div>
            </div>
        </footer>



<?php wp_footer(); ?>
<!--jsー-->
<script src="<?php echo get_template_directory_uri(); ?>/js/slick.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/function.js"></script>
</body>

</html>