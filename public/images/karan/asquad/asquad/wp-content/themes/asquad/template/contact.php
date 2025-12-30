<?php
/**
 * Template Name: Contact
 */
get_header();
?>



<section class="relative py-20 bg-white dark:bg-accent ">
    <!-- Floating Dance Elements (Decorative) -->
    <!-- <div class="absolute top-20 left-10 w-16 h-16 opacity-20">
          <svg viewBox="0 0 100 100" class="text-secondary">
            <path
              fill="currentColor"
              d="M50 20c-8.284 0-15 6.716-15 15 0 8.284 6.716 15 15 15 8.284 0 15-6.716 15-15 0-8.284-6.716-15-15-15zm0 25c-5.523 0-10-4.477-10-10s4.477-10 10-10 10 4.477 10 10-4.477 10-10 10zm25 20a5 5 0 0 1 5 5v25a5 5 0 0 1-5 5H25a5 5 0 0 1-5-5V70a5 5 0 0 1 5-5h50z"
            />
          </svg>
        </div> -->

    <div class="container mx-auto px-6 relative z-10">
        <!-- Contact Header with Animated Underline -->
        <div class="text-center mb-16 dark:text-white" data-aos="fade-down">
            <h2 class="text-4xl md:text-5xl font-display font-bold  mb-4 inline-block relative">
                Let's Dance Together
                <span
                    class="absolute bottom-0 left-0 w-full h-1 bg-secondary origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></span>
            </h2>
            <p class="text-xl max-w-2xl mx-auto">
                Reach out to schedule classes, ask questions, or just share your
                love for dance!
            </p>
        </div>

        <!-- Main Contact Content -->
        <div class="grid md:grid-cols-2 gap-12 lg:gap-20">
            <!-- Animated Form Section -->
            <div class="space-y-8 " data-aos="fade-right">
                <div class="relative group">
                    <div
                        class="absolute -inset-1 bg-gradient-to-r from-secondary to-primary rounded-lg blur opacity-25 group-hover:opacity-75 transition duration-500">
                    </div>
                    <div class="relative bg-white dark:bg-primary dark:text-white p-8 rounded-lg shadow-lg">
                        <form class="space-y-6" id="contactForm">
                            <!-- Floating Label Inputs -->
                            <div class="relative">
                                <input type="text" id="name"
                                    class=" dark:bg-primary dark:text-white  w-full px-4 py-3 border-b-2 border-gray-200 focus:border-secondary outline-none peer"
                                    required />
                                <label for="name"
                                    class="absolute dark:bg-primary dark:text-white  left-4 top-3 text-gray-400 peer-focus:text-secondary peer-focus:-translate-y-5 peer-focus:scale-90 peer-valid:-translate-y-5 peer-valid:scale-90 transition-all duration-300">Full
                                    Name</label>
                            </div>

                            <div class="relative">
                                <input type="email" id="email"
                                    class="dark:bg-primary dark:text-white  w-full px-4 py-3 border-b-2 border-gray-200 focus:border-secondary outline-none peer"
                                    required />
                                <label for="email"
                                    class=" dark:bg-primary dark:text-white absolute left-4 top-3 text-gray-400 peer-focus:text-secondary peer-focus:-translate-y-5 peer-focus:scale-90 peer-valid:-translate-y-5 peer-valid:scale-90 transition-all duration-300">Email
                                    Address</label>
                            </div>
                            <div class="relative">
                                <select id="subject"
                                    class="dark:bg-primary dark:text-white w-full px-4 py-3 border-b-2 border-gray-200 focus:border-secondary outline-none appearance-none peer bg-transparent"
                                    required>
                                    <option value="" selected disabled hidden></option>
                                    <option value="classes">Class Inquiry</option>
                                    <option value="events">Event Booking</option>
                                    <option value="general">General Question</option>
                                </select>
                                <label for="subject"
                                    class="dark:bg-primary dark:text-white absolute left-4 top-3 text-gray-400 peer-focus:text-secondary peer-focus:-translate-y-5 peer-focus:scale-90 peer-valid:-translate-y-5 peer-valid:scale-90 transition-all duration-300">Subject</label>
                                <div class="absolute right-3 top-4 text-gray-400 pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>


                            <div class="relative">
                                <textarea id="message" rows="4"
                                    class="dark:bg-primary dark:text-white w-full px-4 py-3 border-b-2 border-gray-200 focus:border-secondary outline-none peer"></textarea>
                                <label for="message"
                                    class="dark:bg-primary dark:text-white absolute left-4 top-3 text-gray-400 peer-focus:text-secondary peer-focus:-translate-y-5 peer-focus:scale-90 peer-valid:-translate-y-5 peer-valid:scale-90 transition-all duration-300">Your
                                    Message</label>
                            </div>

                            <button type="submit"
                                class="relative overflow-hidden bg-secondary hover:bg-purple-600 text-light font-display font-medium px-8 py-3 rounded-full transition-all group">
                                <span class="relative z-10">Send Message</span>
                                <span
                                    class="absolute inset-0 bg-primary opacity-0 group-hover:opacity-20 transition duration-500"></span>
                                <span
                                    class="absolute -inset-1 bg-white/30 rounded-full opacity-0 group-hover:opacity-100 group-hover:animate-ping transition duration-700"></span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Info with Interactive Cards -->
            <div class="space-y-8" data-aos="fade-left">
                <!-- Studio Hours Card -->
                <div
                    class="bg-white p-8 rounded-2xl shadow-lg border-l-4 border-secondary transform hover:-translate-y-2 transition duration-300 dark:bg-accent dark:text-white">
                    <h3 class="text-2xl font-display font-bold text-primary mb-6 flex items-center dark:text-white ">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mr-3 text-secondary" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Studio Hours
                    </h3>
                    <ul class="space-y-3">
                        <li class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="font-medium">Monday - Friday</span>
                            <span>9:00 AM - 9:00 PM</span>
                        </li>
                        <li class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="font-medium">Saturday</span>
                            <span>10:00 AM - 6:00 PM</span>
                        </li>
                        <li class="flex justify-between">
                            <span class="font-medium">Sunday</span>
                            <span>Closed</span>
                        </li>
                    </ul>
                </div>

                <!-- Contact Methods Card -->
                <div class="bg-primary text-light p-8 rounded-2xl shadow-lg relative overflow-hidden">
                    <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-secondary/10 rounded-full"></div>
                    <div class="relative z-10">
                        <h3 class="text-2xl font-display font-bold mb-6">
                            Contact Methods
                        </h3>
                        <div class="space-y-4">
                            <a href="tel:+15551234567" class="flex items-center space-x-4 group">
                                <div
                                    class="w-12 h-12 bg-secondary/20 rounded-full flex items-center justify-center group-hover:bg-secondary transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <?php $value = get_field('contact_information', 'option'); ?>

                                <span class="font-medium"><?php echo $value['mobile_number_1'] ?></span>
                            </a>
                            <a href="mailto:info@rhythmmotion.com" class="flex items-center space-x-4 group">
                                <div
                                    class="w-12 h-12 bg-secondary/20 rounded-full flex items-center justify-center group-hover:bg-secondary transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span class="font-medium"><?php echo $value['email'] ?></span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Social Media Card -->
                <div class="bg-white p-8 rounded-2xl shadow-lg dark:bg-primary dark:text-white">
                    <h3 class="text-2xl font-display font-bold text-primary mb-6 dark:text-white">
                        Follow Our Moves
                    </h3>
                    <?php $value = get_field('social_media_links', 'option'); ?>

                    <div class="flex justify-center space-x-4">
                        <a href="<?php echo $value['facebook'] ?>"
                            class="w-12 h-12 bg-primary dark:bg-white dark:text-primary dark:hover:bg-secondary hover:bg-secondary text-light rounded-full flex items-center justify-center transition transform hover:-translate-y-1 hover:shadow-lg">
                            <!-- Facebook Icon -->
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" />
                            </svg>
                        </a>
                        <a href="<?php echo $value['instagram'] ?>"
                            class="w-12 h-12 bg-primary hover:bg-secondary dark:bg-white dark:text-primary dark:hover:bg-secondary text-light rounded-full flex items-center justify-center transition transform hover:-translate-y-1 hover:shadow-lg">
                            <!-- Instagram Icon -->
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                            </svg>
                        </a>
                        <!-- Add more social icons -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Animated Map Section -->
        <div class="mt-20 rounded-2xl overflow-hidden shadow-xl relative group" data-aos="zoom-in">
            <div
                class="absolute inset-0 bg-gradient-to-r from-primary/30 to-secondary/30 opacity-0 group-hover:opacity-100 transition duration-500 z-10 flex items-center justify-center">
                <button
                    class="bg-white text-primary px-6 py-2 rounded-full font-display font-bold shadow-lg transform scale-0 group-hover:scale-100 transition duration-500">
                    Get Directions
                </button>
            </div>
            <iframe src="https://maps.google.com/maps?q=123%20Dance%20Avenue&t=&z=13&ie=UTF8&iwloc=&output=embed"
                class="w-full h-96 lazy" loading="lazy" style="border: 0" allowfullscreen>
            </iframe>
        </div>
    </div>
</section>


<?php get_footer(); ?>