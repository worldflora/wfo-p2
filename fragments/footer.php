<?php

    $classification_date = DateTime::createFromFormat('Y-m-d', $classification_version . '-01');
    
?>

</main>

<footer class="footer container-lg border-top">

    <div class="row align-items-start">

        <div class="col-md">
            <p>
            <h4>World Flora Online</h4>
            c/o Geneva Botanic Garden</br>
            1 Chemin de l'Impérarice</br>
            1292 Chambésy - Geneva</br>
            Switzerland</br>
            <a href="mailto:contact@worldfloraonline.org">contact@worldfloraonline.org</a></br>
            </p>
            <p>
                <a href="/pages/terms.md">Terms of Use</a>
                |
                <a href="/pages/Privacy.md">Privacy</a>
            </p>
        </div>

        <div class="col-md">
            <p>
            <h4>Follow us</h4>
            <p>

                <!-- LinkedIn -->
                <a href="https://www.linkedin.com/company/world-flora-online/posts/" class="icon-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-linkedin" viewBox="0 0 16 16">
                        <path
                            d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 3.226 2.4 3.934c0 .694.521 1.248 1.327 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225z" />
                    </svg>
                    LinkedIn</a><br />

                <!-- Facebook -->
                <a href="https://www.facebook.com/WorldFloraOnline" class="icon-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-facebook" viewBox="0 0 16 16">
                        <path
                            d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951" />
                    </svg>
                    Facebook</a><br />

                <!-- X/Twitter -->
                <a href="https://twitter.com/TheWorldFlora" class="icon-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-twitter-x" viewBox="0 0 16 16">
                        <path
                            d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z" />
                    </svg>
                    Twitter</a>
            </p>
        </div>

        <div class="col-md text-end">
            <img src="/images/wfo_logo_mono_gray.svg" alt="World Flora Online Logo in gray"
                style="width: 100%;margin-right: 1em; margin-top: 1em;" />
        </div>

    </div>
    <!--
  <div class="container">
        <ul class="nav navbar justify-content-center pb-1 mb-3 " >
            <li class="nav-item"><a href="/pages/copyright.md" class="nav-link" style="color: gray;">Copyright</a></li>
            <li class="nav-item"><a href="/pages/cite.md" class="nav-link" style="color: gray;">How to cite</a></li>
            <li class="nav-item"><a href="mailto:contact@worldfloraonline.org?subject=Enquiry from portal" class="nav-link" style="color: gray;">Contact</a></li>
            <li class="nav-item"><a href="/pages/terms.md" class="nav-link" style="color: gray;">Terms of Use</a></li>
            <li class="nav-item"><a href="/pages/privacy.md" class="nav-link" style="color: gray;">Privacy</a></li>
            <li class="nav-item"><a href="/pages/socials.md" class="nav-link" style="color: gray;">Social Media</a></li>
            <li class="nav-item"><button class="nav-link" style="color: gray;" data-bs-toggle="modal" data-bs-target="#classification_modal">Index State</button></li>
        </ul>
  </div>
-->
    <div class="wfo-botguard">
        <?php echo BotGuard::summaryString(); ?>
        <a data-bs-toggle="modal" data-bs-target="#classification_modal">| Index State</a>
    </div>
</footer>

<?php
  // modal dialogues are all put at the bottom
  require_once('../fragments/modal_facet_description.php');
  require_once('../fragments/modal_facet_value_description.php');
  require_once('../fragments/modal_facet_prov.php');
  require_once('../fragments/modal_row_metadata.php');
  require_once('../fragments/modal_data_source.php');
  require_once('../fragments/modal_data_version.php');
  require_once('../fragments/modal_download_progress.php');
?>

<script src="/theme/js/bootstrap.bundle.min.js">
</script>
<script src="/js/main.js"></script>


</body>

</html>