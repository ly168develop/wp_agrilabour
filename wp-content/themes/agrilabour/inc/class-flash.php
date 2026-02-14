<?php
class WP_Flash_Message
{
    protected static function key()
    {
        return 'wp_flash_' . get_current_user_id();
    }

    public static function set($message, $type = 'success', $expiration = 30)
    {
        set_transient(
            self::key(),
            [
                'type' => sanitize_key($type),
                'message' => wp_kses_post($message),
            ],
            $expiration
        );
    }

    public static function get()
    {
        $flash = get_transient(self::key());

        if ($flash) {
            delete_transient(self::key());
            return $flash;
        }

        return false;
    }

    public static function display()
    {
        $flash = self::get();

        if (!$flash) {
            return;
        }

        printf(
            '<div class="wp-flash-container">
                <div class="wp-flash wp-flash-%s">%s</div>
            </div>',
            esc_attr($flash['type']),
            esc_html($flash['message'])
        );
    }
}

?>