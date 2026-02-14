<?php
/**
 * Custom My Account login/register view (MVC).
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_customer_login_form');

$registration_enabled = get_option('woocommerce_enable_myaccount_registration') === 'yes';
?>

<section class="mvc-auth">
    <div class="mvc-auth__hero">
        <p class="mvc-auth__eyebrow">Tea Forte Account</p>
        <h1 class="mvc-auth__title">Sign in or create your account</h1>
        <p class="mvc-auth__subtitle">Track orders, save addresses, and checkout faster with a customer account.</p>
    </div>

    <div class="mvc-auth__grid">
        <div class="mvc-auth__card">
            <h2 class="mvc-auth__card-title"><?php esc_html_e('Login', 'woocommerce'); ?></h2>
            <p class="mvc-auth__card-text">Welcome back. Enter your credentials to continue.</p>

            <form class="mvc-auth__form" method="post" novalidate>
                <?php do_action('woocommerce_login_form_start'); ?>

                <p class="mvc-auth__field">
                    <label class="mvc-auth__label" for="username">
                        <?php esc_html_e('Username or email address', 'woocommerce'); ?>&nbsp;<span class="mvc-auth__required">*</span>
                    </label>
                    <input type="text" class="mvc-auth__input" name="username" id="username" autocomplete="username" value="<?php echo isset($_POST['username']) ? esc_attr(wp_unslash($_POST['username'])) : ''; ?>" />
                </p>

                <p class="mvc-auth__field">
                    <label class="mvc-auth__label" for="password">
                        <?php esc_html_e('Password', 'woocommerce'); ?>&nbsp;<span class="mvc-auth__required">*</span>
                    </label>
                    <input type="password" class="mvc-auth__input" name="password" id="password" autocomplete="current-password" />
                </p>

                <?php do_action('woocommerce_login_form'); ?>

                <div class="mvc-auth__row">
                    <label class="mvc-auth__remember">
                        <input class="mvc-auth__checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" />
                        <span><?php esc_html_e('Remember me', 'woocommerce'); ?></span>
                    </label>
                    <a class="mvc-auth__link" href="<?php echo esc_url(wp_lostpassword_url()); ?>">
                        <?php esc_html_e('Lost your password?', 'woocommerce'); ?>
                    </a>
                </div>

                <?php wp_nonce_field('woocommerce-login', 'woocommerce-login-nonce'); ?>
                <button type="submit" class="mvc-auth__button mvc-auth__button--primary" name="login" value="<?php esc_attr_e('Log in', 'woocommerce'); ?>">
                    <?php esc_html_e('Log in', 'woocommerce'); ?>
                </button>

                <?php do_action('woocommerce_login_form_end'); ?>
            </form>
        </div>

        <?php if ($registration_enabled) : ?>
            <div class="mvc-auth__card mvc-auth__card--accent">
                <h2 class="mvc-auth__card-title"><?php esc_html_e('Register', 'woocommerce'); ?></h2>
                <p class="mvc-auth__card-text">Create an account in under a minute.</p>

                <form method="post" class="mvc-auth__form" <?php do_action('woocommerce_register_form_tag'); ?>>
                    <?php do_action('woocommerce_register_form_start'); ?>

                    <?php if ('no' === get_option('woocommerce_registration_generate_username')) : ?>
                        <p class="mvc-auth__field">
                            <label class="mvc-auth__label" for="reg_username">
                                <?php esc_html_e('Username', 'woocommerce'); ?>&nbsp;<span class="mvc-auth__required">*</span>
                            </label>
                            <input type="text" class="mvc-auth__input" name="username" id="reg_username" autocomplete="username" value="<?php echo isset($_POST['username']) ? esc_attr(wp_unslash($_POST['username'])) : ''; ?>" />
                        </p>
                    <?php endif; ?>

                    <p class="mvc-auth__field">
                        <label class="mvc-auth__label" for="reg_email">
                            <?php esc_html_e('Email address', 'woocommerce'); ?>&nbsp;<span class="mvc-auth__required">*</span>
                        </label>
                        <input type="email" class="mvc-auth__input" name="email" id="reg_email" autocomplete="email" value="<?php echo isset($_POST['email']) ? esc_attr(wp_unslash($_POST['email'])) : ''; ?>" />
                    </p>

                    <?php if ('no' === get_option('woocommerce_registration_generate_password')) : ?>
                        <p class="mvc-auth__field">
                            <label class="mvc-auth__label" for="reg_password">
                                <?php esc_html_e('Password', 'woocommerce'); ?>&nbsp;<span class="mvc-auth__required">*</span>
                            </label>
                            <input type="password" class="mvc-auth__input" name="password" id="reg_password" autocomplete="new-password" />
                        </p>
                    <?php else : ?>
                        <p class="mvc-auth__notice">
                            <?php esc_html_e('A password will be sent to your email address.', 'woocommerce'); ?>
                        </p>
                    <?php endif; ?>

                    <?php do_action('woocommerce_register_form'); ?>

                    <?php wp_nonce_field('woocommerce-register', 'woocommerce-register-nonce'); ?>
                    <button type="submit" class="mvc-auth__button mvc-auth__button--dark" name="register" value="<?php esc_attr_e('Register', 'woocommerce'); ?>">
                        <?php esc_html_e('Create account', 'woocommerce'); ?>
                    </button>

                    <?php do_action('woocommerce_register_form_end'); ?>
                </form>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php do_action('woocommerce_after_customer_login_form'); ?>
