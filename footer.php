<!-- ============================================================
     footer.php — NEW FILE
     Place in: /wp-content/themes/nexgen-tech/footer.php
     Closes the page opened in header.php + index.php
     ============================================================ -->

<!-- ── CONTACT SECTION (NEW) ── -->
<section id="contact" class="py-32 px-6 md:px-20 bg-slate-950 text-white overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">

            <!-- Left: Heading + info -->
            <div class="reveal-kinetic opacity-0">
                <h2 class="text-5xl md:text-7xl font-black tracking-tighter mb-6">
                    Let's <span class="text-cyan-400">Talk.</span>
                </h2>
                <p class="text-slate-400 text-lg leading-relaxed mb-10 max-w-md">
                    Ready to build something extraordinary? Reach out and one of our founders will get back to you within 24 hours.
                </p>

                <div class="space-y-6 text-slate-300">
                    <!-- Update these with your real contact details -->
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center">
                            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="text-sm">mohammadmustafa1750@gmail.com</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center">
                            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <span class="text-sm">+92 3354676749</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center">
                            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <span class="text-sm">peshawar, Pakistan</span>
                    </div>
                </div>
            </div>

            <!-- Right: Contact Form -->
            <!-- Uses WordPress default contact handling; install CF7 or WPForms for real submissions -->
            <div class="reveal-kinetic opacity-0">
                <?php
                // If Contact Form 7 is active, replace the shortcode ID below
                // [contact-form-7 id="YOUR_FORM_ID" title="Contact form 1"]
                // Otherwise the raw HTML form below will work as a mailto fallback
                if ( shortcode_exists('contact-form-7') ) {
                    echo do_shortcode('[contact-form-7 id="8ef5855" title="Contact form 1"]');
                } else {
                ?>
                <form
                    action="mailto:hello@nexgentech.com"
                    method="post"
                    enctype="text/plain"
                    class="space-y-5"
                >
                    <div>
                        <input
                            type="text"
                            name="name"
                            placeholder="Your Name"
                            required
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-5 py-4 text-white placeholder-slate-500 text-sm focus:outline-none focus:border-cyan-500 transition-colors"
                        >
                    </div>
                    <div>
                        <input
                            type="email"
                            name="email"
                            placeholder="Email Address"
                            required
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-5 py-4 text-white placeholder-slate-500 text-sm focus:outline-none focus:border-cyan-500 transition-colors"
                        >
                    </div>
                    <div>
                        <select
                            name="service"
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-5 py-4 text-slate-400 text-sm focus:outline-none focus:border-cyan-500 transition-colors appearance-none"
                        >
                            <option value="" disabled selected>Service Interested In</option>
                            <option value="app">App Development</option>
                            <option value="wp">WordPress Themes</option>
                            <option value="web">Web Development</option>
                            <option value="seo">SEO</option>
                            <option value="design">Graphic Designing</option>
                            <option value="cloud">Cloud Computing</option>
                        </select>
                    </div>
                    <div>
                        <textarea
                            name="message"
                            rows="5"
                            placeholder="Tell us about your project..."
                            required
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-5 py-4 text-white placeholder-slate-500 text-sm focus:outline-none focus:border-cyan-500 transition-colors resize-none"
                        ></textarea>
                    </div>
                    <!-- NEW BUTTON: Send Message CTA -->
                    <button
                        type="submit"
                        class="w-full bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-black text-sm uppercase tracking-widest py-4 rounded-xl transition-all duration-300 hover:scale-[1.02]"
                    >
                        Send Message →
                    </button>
                </form>
                <?php } ?>
            </div>

        </div>
    </div>
</section>
<!-- ── /CONTACT SECTION ── -->


<!-- ── FOOTER (NEW) ── -->
<footer class="bg-slate-950 border-t border-white/5 px-6 md:px-20 py-12">
    <div class="max-w-7xl mx-auto">

        <!-- Footer Top: Logo + Nav + Socials -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-10 mb-10">

            <!-- Logo -->
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <img src="data:image/png;base64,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" alt="NEXGEN" class="h-10 w-auto brightness-0 invert">
            </a>
            </a>

            <!-- Footer Navigation — registered in functions.php as 'footer-menu' -->
            <?php
            wp_nav_menu([
                'theme_location' => 'footer-menu',
                'container'      => 'nav',
                'container_class'=> 'flex flex-wrap gap-6',
                'menu_class'     => 'flex flex-wrap gap-6',
                'link_before'    => '<span class="text-xs font-bold uppercase tracking-widest text-slate-500 hover:text-cyan-400 transition-colors">',
                'link_after'     => '</span>',
                'fallback_cb'    => false,
            ]);
            ?>

            <!-- Social Icons — update hrefs with real URLs -->
            <div class="flex gap-4">
                <!-- LinkedIn -->
                <a href="https://www.linkedin.com/in/mustafa-undefined-1263873b6?trk=contact-info" target="_blank" rel="noopener noreferrer"
                   class="w-9 h-9 rounded-full border border-white/10 flex items-center justify-center text-slate-500 hover:text-cyan-400 hover:border-cyan-400 transition-all">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                </a>
                <!-- Twitter / X -->
                <a href="https://x.com/whoknowsmaybe9" target="_blank" rel="noopener noreferrer"
                   class="w-9 h-9 rounded-full border border-white/10 flex items-center justify-center text-slate-500 hover:text-cyan-400 hover:border-cyan-400 transition-all">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                    </svg>
                </a>
                <!-- Instagram -->
                <a href="https://www.instagram.com/mustafa.__.ahmadzai?igsh=MWh2N3ozb3Y1azdmNg==" target="_blank" rel="noopener noreferrer"
                   class="w-9 h-9 rounded-full border border-white/10 flex items-center justify-center text-slate-500 hover:text-cyan-400 hover:border-cyan-400 transition-all">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Footer Widget Area (optional — shows if widgets are added in WP Admin > Appearance > Widgets) -->
        <?php if ( is_active_sidebar('footer-widgets') ) : ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 py-10 border-t border-white/5 text-slate-400 text-sm">
            <?php dynamic_sidebar('footer-widgets'); ?>
        </div>
        <?php endif; ?>

        <!-- Footer Bottom: Copyright -->
        <div class="pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-slate-600 text-xs uppercase tracking-widest">
                © <?php echo date('Y'); ?> NEXGEN Tech. All rights reserved.
            </p>
            <p class="text-slate-700 text-xs">
                Built by <span class="text-cyan-500">Mustafa, Farhaan & Hamza</span>
            </p>
        </div>

    </div>
</footer>
<!-- ── /FOOTER ── -->

<!-- GSAP ScrollTrigger animation for contact section (reuses existing .reveal-kinetic logic) -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.utils.toArray('#contact .reveal-kinetic').forEach((elem) => {
            gsap.to(elem, {
                scrollTrigger: { trigger: elem, start: "top 85%", toggleActions: "play none none none" },
                opacity: 1, x: 0, y: 0, duration: 1.5, ease: "expo.out",
                startAt: { x: 100, opacity: 0 }
            });
        });
    }
});
</script>

<?php wp_footer(); ?>
</body>
</html>
