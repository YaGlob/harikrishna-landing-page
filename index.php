<?php
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

$pageTitle = 'Best Cardiologist in Chennai | Expert Heart Specialist';
include 'includes/site-paths.php';
include 'includes/header.php';
?>

<main>
    <section id="home" class="hero section-hero">
        <div class="container hero-grid">
            <div class="hero-copy fade-in">
                <span class="eyebrow">Premium Cardiology Care</span>
                <h1>Advanced Cardiac Care With <span>Expertise &amp; Compassion</span></h1>
                <p class="hero-subtitle">Trusted heart care from an experienced cardiologist, combining advanced cardiac treatments with calm, personal guidance.</p>
                <div class="hero-highlights">
                    <span>25+ Years Experience</span>
                    <span>Modern Cardiac Procedures</span>
                    <span>Patient Focused Care</span>
                </div>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="#appointment">Book Appointment</a>
                    <a class="btn btn-outline" href="tel:+919840169159">Call Now</a>
                </div>
            </div>
            <div class="hero-visual fade-in">
                <div class="doctor-card">
                    <img src="assets/images/doctor.png" alt="Dr. Harikrishnan cardiologist" class="doctor-image">
                    <div class="experience-badge">
                        <strong>20+</strong>
                        <span>Years of trusted cardiac care</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="section">
        <div class="container">
            <div class="section-heading fade-in">
                <span class="eyebrow">About Doctor</span>
                <h2>Meet Dr. Harikrishnan</h2>
                <p>Experienced cardiologist providing advanced cardiac treatment with modern technology and patient focused care.</p>
            </div>
            <div class="feature-grid">
                <article class="feature-card fade-in">
                    <span class="card-icon">25+</span>
                    <h3>Years Experience</h3>
                    <p>Dedicated cardiac care backed by decades of clinical expertise.</p>
                </article>
                <article class="feature-card fade-in">
                    <span class="card-icon">100+</span>
                    <h3>Awards</h3>
                    <p>Recognized commitment to patient care, clinical excellence, and service.</p>
                </article>
                <article class="feature-card fade-in">
                    <span class="card-icon">25K+</span>
                    <h3>Patients</h3>
                    <p>Trusted by thousands of patients for dependable heart care.</p>
                </article>
                <article class="feature-card fade-in">
                    <span class="card-icon">AT</span>
                    <h3>Advanced Treatments</h3>
                    <p>Modern treatment pathways for complex and routine cardiac conditions.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="treatments" class="section section-soft">
        <div class="container">
            <div class="section-heading fade-in">
                <span class="eyebrow">Treatments &amp; Services</span>
                <h2>Comprehensive Heart Care Services</h2>
                <p>Complete cardiology support from diagnosis to advanced cardiac treatment.</p>
            </div>
            <div class="service-grid">
                <?php
                $services = [
                    'Coronary Angiogram',
                    'Angioplasty',
                    'Stent Implantation',
                    'TAVI / TAVR',
                    'Pacemaker Treatment',
                    'Heart Failure Treatment',
                    'ECG',
                    'Echocardiogram',
                    'Holter Monitoring',
                    'Cardiac Health Checkup',
                ];

                foreach ($services as $service) :
                ?>
                    <article class="service-card fade-in">
                        <span class="service-icon">HC</span>
                        <h3><?php echo htmlspecialchars($service, ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p>Specialized care with accurate assessment and individual treatment guidance.</p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="services" class="section">
        <div class="container">
            <div class="section-heading fade-in">
                <span class="eyebrow">Why Choose Us</span>
                <h2>Trusted Cardiology Expertise</h2>
            </div>
            <div class="choose-grid">
                <article class="accent-card fade-in">
                    <h3>Expert Cardiologist</h3>
                    <p>Experienced clinical judgment for simple and complex heart conditions.</p>
                </article>
                <article class="accent-card fade-in">
                    <h3>Advanced Technology</h3>
                    <p>Modern diagnostic and treatment support for dependable care.</p>
                </article>
                <article class="accent-card fade-in">
                    <h3>Accurate Diagnosis</h3>
                    <p>Detailed evaluation to understand symptoms and cardiac risk clearly.</p>
                </article>
                <article class="accent-card fade-in">
                    <h3>Personalized Treatment</h3>
                    <p>Care plans tailored to patient needs, goals, and recovery journey.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section section-gradient">
        <div class="container">
            <div class="section-heading section-heading-light fade-in">
                <span class="eyebrow">How It Works</span>
                <h2>Your Heart Care Journey</h2>
            </div>
            <div class="timeline">
                <article class="timeline-step fade-in">
                    <span>01</span>
                    <h3>Consultation</h3>
                    <p>Discuss symptoms, medical history, and cardiac concerns.</p>
                </article>
                <article class="timeline-step fade-in">
                    <span>02</span>
                    <h3>Diagnosis</h3>
                    <p>Run appropriate cardiac tests for a clear clinical picture.</p>
                </article>
                <article class="timeline-step fade-in">
                    <span>03</span>
                    <h3>Treatment Planning</h3>
                    <p>Choose a treatment approach based on condition and risk.</p>
                </article>
                <article class="timeline-step fade-in">
                    <span>04</span>
                    <h3>Recovery Support</h3>
                    <p>Ongoing follow-up to support recovery and heart health.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="testimonials" class="section">
        <div class="container">
            <div class="section-heading fade-in">
                <span class="eyebrow">Testimonials</span>
                <h2>Patient Reviews</h2>
            </div>
            <div class="testimonial-grid">
                <article class="testimonial-card fade-in">
                    <div class="stars">5 / 5 Rating</div>
                    <p>"The consultation was clear and reassuring. The doctor explained every step and gave us confidence during treatment."</p>
                    <h3>Ramesh K.</h3>
                </article>
                <article class="testimonial-card fade-in">
                    <div class="stars">5 / 5 Rating</div>
                    <p>"Excellent cardiac care with a very professional team. Appointment and diagnosis were handled smoothly."</p>
                    <h3>Meena S.</h3>
                </article>
                <article class="testimonial-card fade-in">
                    <div class="stars">5 / 5 Rating</div>
                    <p>"A compassionate cardiologist who listens patiently and recommends the right treatment without confusion."</p>
                    <h3>Arun P.</h3>
                </article>
                <article class="testimonial-card fade-in">
                    <div class="stars">5 / 5 Rating</div>
                    <p>"A compassionate cardiologist who listens patiently and recommends the right treatment without confusion."</p>
                    <h3>John Doe.</h3>
                </article>
            </div>
        </div>
    </section>

    <section id="appointment" class="section section-soft">
        <div class="container">
            <div class="appointment-layout">
                <div class="appointment-contact fade-in" id="contact">
                    <span class="eyebrow">Contact Us</span>
                    <h2>Plan Your Visit</h2>
                    <ul class="contact-list">
                        <li><strong>Address:</strong> 6, Rathnapuri, Koyambedu, Chennai, Tamil Nadu 600107</li>
                        <li><strong>Phone:</strong> <a href="tel:+919840169159">098401 69159</a></li>
                        <li><strong>Monday - Saturday:</strong> 4:30 PM - 7:30 PM</li>
                        <li><strong>Sunday:</strong> Closed</li>
                    </ul>
                    <div class="appointment-map">
                        <iframe title="Clinic map" src="https://www.google.com/maps?q=6%2C%20Rathnapuri%2C%20Koyambedu%2C%20Chennai%2C%20Tamil%20Nadu%20600107&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                </div>

                <div class="appointment-card fade-in">
                    <span class="eyebrow">Book Appointment</span>
                    <h2>Book Your Cardiology Visit</h2>
                    <form class="appointment-form" id="appointmentForm" novalidate data-thank-you-url="<?php echo htmlspecialchars($thankYouUrl, ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="form-row">
                            <label for="name">Name <span class="required-star" aria-hidden="true">*</span></label>
                            <input type="text" id="name" name="name" minlength="2" maxlength="60" pattern="[A-Za-z .]{2,60}" title="Enter letters and spaces only" autocomplete="name" required>
                        </div>
                        <div class="form-row">
                            <label for="mobile">Phone Number <span class="required-star" aria-hidden="true">*</span></label>
                            <input type="tel" id="mobile" name="mobile" inputmode="numeric" minlength="10" maxlength="10" pattern="[6-9][0-9]{9}" title="Enter a valid 10-digit phone number" autocomplete="tel" required>
                        </div>
                        <div class="form-row">
                            <label for="email">Email <span class="required-star" aria-hidden="true">*</span></label>
                            <input type="email" id="email" name="email" maxlength="120" autocomplete="email" required>
                        </div>
                        <div class="form-row">
                            <label for="specialty">Specialty <span class="required-star" aria-hidden="true">*</span></label>
                            <select id="specialty" name="specialty" required>
                                <option value="">Choose a specialty</option>
                                <?php foreach ($services as $service) : ?>
                                    <option value="<?php echo htmlspecialchars($service, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($service, ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-row">
                            <label for="appointment_time">Date &amp; Time <span class="required-star" aria-hidden="true">*</span></label>
                            <input type="datetime-local" id="appointment_time" name="appointment_time" required>
                        </div>
                        <button class="btn btn-primary btn-full" type="submit" id="appointmentSubmitBtn">Submit</button>
                        <p class="form-note">Your information is used only for appointment coordination.</p>
                    </form>
                    <!-- form-build: emailjs-v5 -->
                </div>
            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
