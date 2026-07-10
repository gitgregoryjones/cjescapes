<footer class="bg-slate-900 text-white pt-16 pb-8">
    <div class="mx-auto max-w-7xl px-6">
        <div class="grid lg:grid-cols-4 gap-12 mb-12">
            <div>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>#home" class="flex items-center gap-2 mb-6">
                    <div class="h-10 w-10 rounded-full bg-gradient-to-r from-teal-500 to-sky-500"></div>
                    <span class="text-xl font-bold">CJ Travel<span class="text-teal-400">Escapes</span></span>
                </a>
                <p class="text-slate-400 mb-6">Luxury travel planning with a personal touch. Creating unforgettable experiences since 2015.</p>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-6">Quick Links</h4>
                <ul class="space-y-3 text-slate-400">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#home" class="hover:text-white transition-colors">Home</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#about" class="hover:text-white transition-colors">About</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#services" class="hover:text-white transition-colors">Services</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#destinations" class="hover:text-white transition-colors">Destinations</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" class="hover:text-white transition-colors">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-6">Services</h4>
                <ul class="space-y-3 text-slate-400">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" class="hover:text-white transition-colors">Luxury Cruises</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" class="hover:text-white transition-colors">Beach Escapes</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" class="hover:text-white transition-colors">Honeymoons</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" class="hover:text-white transition-colors">Group Travel</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" class="hover:text-white transition-colors">City Getaways</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-6">Travel Inspiration</h4>
                <p class="text-slate-400 mb-4">Subscribe for exclusive travel deals and inspiration.</p>
                <form class="flex gap-2">
                    <input type="email" placeholder="Your email" class="flex-1 px-4 py-2 rounded-full bg-slate-800 border border-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-teal-500">
                    <button class="px-5 py-2 bg-teal-600 rounded-full font-semibold hover:bg-teal-700 transition-colors" type="submit"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
        <div class="pt-8 border-t border-slate-800 flex flex-col md:flex-row justify-between items-center">
            <p class="text-slate-500 text-sm mb-4 md:mb-0">© <?php echo esc_html( gmdate( 'Y' ) ); ?> CJ Travel Escapes. All rights reserved.</p>
            <div class="flex gap-6 text-slate-500 text-sm"><a href="#" class="hover:text-white transition-colors">Privacy Policy</a><a href="#" class="hover:text-white transition-colors">Terms of Service</a></div>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
