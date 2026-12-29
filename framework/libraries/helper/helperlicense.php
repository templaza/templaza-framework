<?php
/**
 * Base layout for all admin pages
 */

namespace TemPlazaFramework\Helpers;

defined( 'ABSPATH' ) || exit;

if(!class_exists('TemPlazaFramework\Helpers\HelperLicense')){
    class HelperLicense{
        protected static $cache  = array();

        public static function get_license($theme){
            $store_id   = __METHOD__;
            $store_id  .= ':'.$theme;
            $store_id   = md5($store_id);

            if(isset(self::$cache[$store_id])){
                return self::$cache[$store_id];
            }

            $theme    = strtolower($theme);

            $license = get_option(self::get_option_name($theme));

            if($license && !isset($license['purchase_code'])){
                $license['purchase_code']   = '';
            }
            // A license saved before license types existed has no type: the templates read this key
            if(is_array($license) && !isset($license['license_type'])){
                $license['license_type']    = '';
            }
            self::$cache[$store_id] = $license;
            return self::$cache[$store_id];
        }

        public static function get_purchase_code($theme)
        {
            $theme = strtolower($theme);
            $license = self::get_license($theme);

            if (!$license || ($license && !$license['purchase_code'])) {
                return false;
            }

            return $license['purchase_code'];

        }

        public static function is_authorised($theme)
        {
            $theme      = strtolower($theme);
            $license    = self::get_license($theme);
            if (!$license || !isset($license['purchase_code'])) {
                return false;
            }

            return $license['purchase_code'] == 'developer'
                || (isset($license['license_type']) && $license['license_type'] == 'tz_membership')
                || (bool) $license['purchase_code'];
        }

        public static function has_expired($theme){
            $theme          = strtolower($theme);
            $license        = self::get_license($theme);

            /* mode developer */
            if($license && isset($license['purchase_code']) && $license['purchase_code']=='developer'){
                return false;
            }
            if($license && isset($license['purchase_code']) && isset($license['license_type']) && $license['license_type']=='tz_membership'){
                return false;
            }

            if(!$license || ($license && isset($license['purchase_code']) && !$license['purchase_code'])){
                return true;
            }

            $purchase_date  = isset($license['purchase_date'])?strtotime($license['purchase_date']):0;
            $support_until  = isset($license['supported_until'])?strtotime($license['supported_until']):0;

            /* mode developer */
            if($license && isset($license['purchase_code']) && $license['purchase_code']=='developer'){
                return false;
            }else{
                if($support_until < current_time('timestamp') || $support_until < $purchase_date){
                    return true;
                }
            }

            return false;
        }

        /**
         * The kind of licence saved for a theme: 'tz_membership' for a licence key of templaza.com,
         * an empty string for an Envato purchase code.
         * */
        public static function get_license_type($theme){
            $license    = self::get_license($theme);

            return ($license && isset($license['license_type']) && $license['license_type'] == 'tz_membership')
                ?'tz_membership':'';
        }

        /**
         * Licence fields to send to our server with a request for a package or a list of products.
         * A licence key of templaza.com is checked against the bare host name it was registered with,
         * an Envato purchase code against the site url.
         * */
        public static function get_request_data($theme){
            $type   = self::get_license_type($theme);
            $domain = get_site_url();

            if($type == 'tz_membership'){
                $host   = wp_parse_url($domain, PHP_URL_HOST);
                $domain = $host?preg_replace('/^www\./', '', $host):$domain;
            }

            return array(
                'license_type'  => $type,
                'domain'        => $domain,
            );
        }

        /**
         * The reason our server refused a request, or an empty string when it did not.
         * The server answers a refusal with JSON that has success = false, under any code
         * (400, 404, 503...), and sometimes with an HTTP error status.
         *
         * @param array|\WP_Error $response Result of wp_remote_post()
         * @return string
         * */
        public static function get_remote_error($response){
            if(is_wp_error($response)){
                return $response -> get_error_message();
            }

            $type   = (string) wp_remote_retrieve_header($response, 'content-type');
            $status = (int) wp_remote_retrieve_response_code($response);

            if(stripos($type, 'json') !== false){
                $data   = json_decode(wp_remote_retrieve_body($response), true);

                if(is_array($data) && array_key_exists('success', $data) && !$data['success']){
                    $message    = isset($data['message'])?trim((string) $data['message']):'';
                    if($message === '' && isset($data['error_description'])){
                        $message    = trim((string) $data['error_description']);
                    }

                    return $message !== ''?$message
                        :__('Our server refused the request. Please check your license.', 'templaza-framework');
                }
            }

            if($status >= 400){
                /* translators: %d - HTTP status code. */
                return sprintf(__('Our server answered with an error (HTTP %d). Please try again later.', 'templaza-framework'), $status);
            }

            return '';
        }

        public static function get_option_name($theme){
            $theme  = strtolower($theme);
            $name   = '_'.TEMPLAZA_FRAMEWORK.'_envato_license__'.$theme;
            return $name;
        }

        public static function generate_secret_key($theme){

            $store_id   = __METHOD__;
            $store_id  .= ':'.$theme;
            $store_id   = md5($store_id);

            if(isset(self::$cache[$store_id])){
                return self::$cache[$store_id];
            }
            $theme    = strtolower($theme);

            self::$cache[$store_id] = md5(uniqid($theme));
            return self::$cache[$store_id];
        }

        public static function get_secret_key($theme){

            $store_id   = __METHOD__;
            $store_id  .= ':'.$theme;
            $store_id   = md5($store_id);

            if(isset(self::$cache[$store_id])){
                return self::$cache[$store_id];
            }

            $option = get_option(self::get_option_name($theme));
            self::$cache[$store_id] = $option['secret_key'];
//            $theme    = strtolower($theme);
//
//            self::$cache[$store_id] = md5(uniqid($theme));
            return self::$cache[$store_id];
        }
    }
}