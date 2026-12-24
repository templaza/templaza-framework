<?php

namespace TemPlazaFramework;

defined('TEMPLAZA_FRAMEWORK') or exit();

/**
 * Serves the Google Fonts a site uses from its own uploads folder.
 *
 * The stylesheet Google returns for a font request is downloaded once, together with the font
 * files it points to, and stored in wp-content/uploads/templaza/google-fonts. Until that copy
 * is complete the page keeps using the Google stylesheet, so nothing breaks while it is built
 * or when the server can not reach Google.
 */
class LocalFonts{

    const CRON_HOOK         = 'templaza_framework_download_google_fonts';
    const FOLDER            = 'templaza/google-fonts';
    const MAX_FONT_FILES    = 600;
    const MAX_FONT_BYTES    = 3145728; // 3 MB for one font file
    const MAX_CSS_BYTES     = 1048576; // 1 MB for the stylesheet

    /**
     * A current browser user agent, so that Google answers with woff2 files and unicode-range rules.
     */
    const USER_AGENT        = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';

    public static function hooks(){
        add_action(self::CRON_HOOK, array(__CLASS__, 'download'));
    }

    /**
     * Whether Google Fonts are served from this site.
     *
     * @param array $options Theme options.
     * @return bool
     */
    public static function is_enabled($options = array()){
        $enabled    = isset($options['google-fonts-local'])
            ?filter_var($options['google-fonts-local'], FILTER_VALIDATE_BOOLEAN):true;

        /**
         * Filters whether Google Fonts are downloaded and served from the uploads folder.
         *
         * @param bool $enabled Value of the "Host Google Fonts locally" theme option.
         */
        return (bool) apply_filters('templaza-framework/google-fonts/local', $enabled);
    }

    /**
     * Get the local copy of a Google Fonts stylesheet.
     *
     * @param string $remote_url A https://fonts.googleapis.com/css... address.
     * @return string|false Address of the local stylesheet, or false while there is none.
     */
    public static function get_stylesheet_url($remote_url){
        if(!static::is_google_stylesheet($remote_url)){
            return false;
        }

        $folder = static::get_folder();
        if(!$folder){
            return false;
        }

        $file   = static::get_stylesheet_name($remote_url);

        if(!file_exists($folder['path'].'/'.$file)){
            if(get_transient(static::get_transient_name('failed', $remote_url))){
                return false;
            }

            if(is_user_logged_in() && current_user_can('manage_options')){
                // An administrator who has just changed a font sees the result on the next page.
                static::download($remote_url, 15);
            }elseif(!wp_next_scheduled(self::CRON_HOOK, array($remote_url))){
                // Visitors never wait for the download.
                wp_schedule_single_event(time(), self::CRON_HOOK, array($remote_url));
            }

            if(!file_exists($folder['path'].'/'.$file)){
                return false;
            }
        }

        return add_query_arg('ver', filemtime($folder['path'].'/'.$file), $folder['url'].'/'.$file);
    }

    /**
     * Download a Google Fonts stylesheet and its font files to the uploads folder.
     *
     * Font files that are already there are kept, so a run that stops when its time is used up is
     * carried on by the next one.
     *
     * @param string $remote_url    A https://fonts.googleapis.com/css... address.
     * @param int    $seconds       Time this run may take. 0 for no limit.
     * @return bool True when the local stylesheet is complete.
     */
    public static function download($remote_url, $seconds = 0){
        if(!static::is_google_stylesheet($remote_url)){
            return false;
        }

        $folder = static::get_folder(true);
        if(!$folder){
            return false;
        }

        $lock   = static::get_transient_name('lock', $remote_url);
        if(get_transient($lock)){
            return false;
        }
        set_transient($lock, 1, 2 * MINUTE_IN_SECONDS);

        $started    = microtime(true);
        $complete   = static::build($remote_url, $folder, $started, (int) $seconds);

        delete_transient($lock);

        if($complete === false){
            // Do not ask Google again on every page view when it can not be reached.
            set_transient(static::get_transient_name('failed', $remote_url), 1, HOUR_IN_SECONDS);
        }

        return $complete === true;
    }

    /**
     * Delete every downloaded stylesheet and font file.
     */
    public static function purge(){
        $folder = static::get_folder();
        if(!$folder || !is_dir($folder['path'])){
            return;
        }
        foreach((array) glob($folder['path'].'/*.{css,woff2,woff,ttf,tmp}', GLOB_BRACE) as $file){
            if(is_file($file)){
                wp_delete_file($file);
            }
        }
    }

    /**
     * @return bool|null True when complete, null when out of time, false on an error.
     */
    protected static function build($remote_url, $folder, $started, $seconds){
        $response   = wp_safe_remote_get($remote_url, array(
            'timeout'               => 10,
            'user-agent'            => self::USER_AGENT,
            'limit_response_size'   => self::MAX_CSS_BYTES,
        ));

        if(is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200){
            return false;
        }

        $css    = wp_remote_retrieve_body($response);
        if(empty($css) || strpos($css, '@font-face') === false){
            return false;
        }

        // Only font files on Google's font host are fetched, whatever the stylesheet says.
        if(!preg_match_all('#url\(\s*[\'"]?(https://fonts\.gstatic\.com/[A-Za-z0-9_\-./%~]+\.(woff2|woff|ttf))[\'"]?\s*\)#',
            $css, $matches, PREG_SET_ORDER)){
            return false;
        }

        $files  = array();
        foreach($matches as $match){
            $files[$match[1]]   = md5($match[1]).'.'.$match[2];
        }

        if(count($files) > self::MAX_FONT_FILES){
            return false;
        }

        foreach($files as $font_url => $font_file){
            $path   = $folder['path'].'/'.$font_file;
            if(file_exists($path) && filesize($path) > 0){
                continue;
            }

            if($seconds > 0 && (microtime(true) - $started) > $seconds){
                return null;
            }

            $font   = wp_safe_remote_get($font_url, array(
                'timeout'               => 15,
                'user-agent'            => self::USER_AGENT,
                'limit_response_size'   => self::MAX_FONT_BYTES,
            ));

            if(is_wp_error($font) || wp_remote_retrieve_response_code($font) !== 200){
                return false;
            }

            $data   = wp_remote_retrieve_body($font);
            if(empty($data) || !static::write($path, $data)){
                return false;
            }
        }

        // The font files sit next to the stylesheet.
        $css    = str_replace(array_keys($files), array_values($files), $css);

        if(strpos($css, 'fonts.gstatic.com') !== false || strpos($css, '@import') !== false){
            return false;
        }

        $css    = '/* Local copy of '.esc_url_raw($remote_url).' */'."\n".$css;

        return static::write($folder['path'].'/'.static::get_stylesheet_name($remote_url), $css)?true:false;
    }

    /**
     * Write a file in one step, so that a half written file is never served.
     */
    protected static function write($path, $data){
        $tmp    = $path.'.'.wp_generate_password(8, false).'.tmp';

        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
        if(file_put_contents($tmp, $data) === false){
            return false;
        }

        // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename
        if(!rename($tmp, $path)){
            wp_delete_file($tmp);
            return false;
        }

        return true;
    }

    protected static function is_google_stylesheet($url){
        if(!is_string($url) || $url === ''){
            return false;
        }

        $parts  = wp_parse_url($url);

        return is_array($parts)
            && isset($parts['scheme'], $parts['host'], $parts['path'])
            && $parts['scheme'] === 'https'
            && $parts['host'] === 'fonts.googleapis.com'
            && in_array($parts['path'], array('/css', '/css2'), true);
    }

    protected static function get_stylesheet_name($remote_url){
        return md5($remote_url).'.css';
    }

    protected static function get_transient_name($type, $remote_url){
        return 'tzfrm_gfonts_'.$type.'_'.md5($remote_url);
    }

    /**
     * @param bool $create Create the folder when it is missing.
     * @return array|false The folder's path and url.
     */
    protected static function get_folder($create = false){
        $upload = wp_upload_dir(null, false);

        if(!empty($upload['error']) || empty($upload['basedir']) || empty($upload['baseurl'])){
            return false;
        }

        $path   = $upload['basedir'].'/'.self::FOLDER;

        if($create && !is_dir($path) && !wp_mkdir_p($path)){
            return false;
        }

        return array(
            'path'  => $path,
            'url'   => set_url_scheme($upload['baseurl'].'/'.self::FOLDER),
        );
    }
}

LocalFonts::hooks();
