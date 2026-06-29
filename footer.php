<!-- this code is footer navigation bar in website -->
<footer class="premium-dark-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 footer-col">
                <h5>Photo-Lab Store</h5>
                <p>Your one-stop shop for the latest cameras, lenses, and photography accessories. Capture your world with us.</p>
                <p>Contact Us: +91 9302385479</p>
            </div>
            <div class="col-md-2 footer-col">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="about.php">About Us</a></li> <!-- Placeholder -->
                    <li><a href="contact.php">Contact</a></li>   <!-- Placeholder -->
                </ul>
            </div>
            <div class="col-md-3 footer-col">
                <h5>Legal & Support</h5>
                <ul class="list-unstyled">
                    <li><a href="privacy.php">Privacy Policy</a></li> <!-- Placeholder -->
                    <li><a href="terms.php">Terms & Conditions</a></li> <!-- Placeholder -->
                    <li><a href="faq.php">FAQ</a></li>                 <!-- Placeholder -->
                </ul>
            </div>
            <div class="col-md-3 footer-col">
                <h5>Follow Us</h5>
                <div class="social-icons">
                    <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="#" target="_blank"><i class="fab fa-youtube"></i></a>
                </div>
                <h5 class="mt-3">Language</h5>
                <div id="google_translate_element"></div>
            </div>
        </div>
        <hr class="footer-hr">
        <div class="row">
            <div class="col-12 text-center">
                <p class="copyright-text">&copy; <?php echo date("Y"); ?> Photo-Lab Store. All Rights Reserved.</p>
            </div>
        </div>
    </div>
</footer>

<script>
function google_translate_elementInit(){
    new google.translate.TranslateElement({ pageLanguage: 'en', layout: google.translate.TranslateElement.InlineLayout.SIMPLE}, 'google_translate_element');
}
</script>
<script src="//translate.google.com/translate_a/element.js?cb=google_translate_elementInit"></script>