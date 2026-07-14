<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Font Awesome (already in layout.php, but safe to include) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        /* FOOTER STYLES - Navbar સાથે મેચ કરેલી થીમ */
        :root {
            --bg-color: #0a192f;      /* Navbar જેવો જ Deep Navy કલર */
            --accent-blue: #0077ff;   /* Navbar જેવો જ Electric Blue */
            --text-main: #ffffff;     
            --text-dim: #cbd5e1;      /* Navbar ની લિંક્સ જેવો આછો ગ્રે/બ્લુ */
            --border-color: rgba(0, 119, 255, 0.2);
            --transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        /* FOOTER CONTAINER */
        .premium-footer {
            background-color: var(--bg-color);
            color: var(--text-main);
            padding: 60px 10% 30px;
            border-top: 2px solid var(--accent-blue);
            margin-top: 50px;
        }

        .footer-top {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 50px;
            margin-bottom: 50px;
        }

        /* BRAND SECTION */
        .brand-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            letter-spacing: 2px;
            margin-bottom: 20px;
            color: var(--text-main);
        }
        
        .brand-section h2 span {
            color: var(--accent-blue);
        }

        .brand-section p {
            color: var(--text-dim);
            font-size: 14px;
            line-height: 1.8;
            max-width: 280px;
        }

        /* LINKS COLUMNS */
        .link-group h4 {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--accent-blue);
            margin-bottom: 25px;
            font-weight: 600;
        }

        .link-group ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .link-group li { 
            margin-bottom: 12px; 
        }

        .link-group a {
            text-decoration: none;
            color: var(--text-dim);
            font-size: 14px;
            transition: var(--transition);
            display: inline-block;
        }

        .link-group a:hover {
            color: var(--accent-blue);
            transform: translateX(8px);
        }

        /* NEWSLETTER */
        .newsletter h4 {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 25px;
            color: var(--accent-blue);
            font-weight: 600;
        }

        .newsletter p {
            font-size: 13px;
            color: var(--text-dim);
            margin-bottom: 20px;
        }

        .input-wrapper {
            display: flex;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 8px;
            transition: var(--transition);
        }

        .input-wrapper:focus-within {
            border-color: var(--accent-blue);
        }

        .input-wrapper input {
            background: transparent;
            border: none;
            color: white;
            width: 100%;
            outline: none;
            font-size: 14px;
        }

        .input-wrapper input::placeholder {
            color: #64748b;
        }

        .input-wrapper button {
            background: transparent;
            border: none;
            color: var(--accent-blue);
            cursor: pointer;
            font-size: 18px;
            transition: transform 0.3s ease;
        }

        .input-wrapper button:hover {
            transform: translateX(5px);
        }

        /* FOOTER BOTTOM */
        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 30px;
            border-top: 1px solid var(--border-color);
            font-size: 13px;
            color: var(--text-dim);
        }

        /* SOCIAL ICONS */
        .social-icons {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .social-link {
            font-size: 1.2rem;
            color: var(--text-dim);
            transition: var(--transition);
            text-decoration: none;
        }

        .social-link:hover {
            color: var(--accent-blue);
            transform: translateY(-5px);
        }

        /* Newsletter success message */
        .newsletter-msg {
            font-size: 12px;
            margin-top: 10px;
            color: #22c55e;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .footer-top {
                grid-template-columns: 1fr 1fr;
                gap: 30px;
            }
            .premium-footer {
                padding: 50px 5% 30px;
            }
        }

        @media (max-width: 600px) {
            .footer-top {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .brand-section p {
                margin: 0 auto;
            }
            .input-wrapper {
                width: 80%;
                margin: 0 auto;
            }
            .footer-bottom {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            .social-icons {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<footer class="premium-footer">
    <div class="footer-top">
        
        <!-- Brand Section -->
        <div class="brand-section">
            <h2>Perfume Palace<span></span></h2>
            <p>Luxury fragrances curated for those who appreciate the finer things in life. Digital excellence in every scent.</p>
        </div>

        <!-- Quick Links - Atelier -->
        <div class="link-group">
            <h4>Atelier</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="shop.php">Shop</a></li>
            </ul>
        </div>

        <!-- Support Links - Dynamic based on login -->
        <div class="link-group">
            <h4>Support</h4>
            <ul>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="profile.php">My Profile</a></li>
                    <li><a href="cart.php">Cart</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>

        <!-- Newsletter Section -->
        <div class="newsletter">
            <h4>Inner Circle</h4>
            <p>Subscribe for exclusive early access to new releases.</p>
            <form action="" method="POST" class="input-wrapper" id="newsletterForm">
                <input type="email" name="newsletter_email" placeholder="Email Address" required>
                <button type="submit">⟶</button>
            </form>
            <div id="newsletterMsg" class="newsletter-msg"></div>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo date("Y"); ?> Perfume Palace. All Rights Reserved.</p>
        
        <div class="social-icons">
            <a href="#" class="social-link"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" class="social-link"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="#" class="social-link"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#" class="social-link"><i class="fa-brands fa-facebook"></i></a>
        </div>
    </div>
</footer>

<!-- Newsletter AJAX Script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#newsletterForm').on('submit', function(e) {
        e.preventDefault();
        var email = $('input[name="newsletter_email"]').val();
        
        $.ajax({
            url: 'newsletter_subscribe.php',
            type: 'POST',
            data: {email: email},
            success: function(response) {
                $('#newsletterMsg').html('<i class="fas fa-check-circle"></i> ' + response).fadeIn();
                $('#newsletterForm')[0].reset();
                setTimeout(function() {
                    $('#newsletterMsg').fadeOut();
                }, 3000);
            },
            error: function() {
                $('#newsletterMsg').html('<i class="fas fa-exclamation-circle"></i> Something went wrong!').css('color', '#ef4444');
            }
        });
    });
});
</script>

</body>
</html>