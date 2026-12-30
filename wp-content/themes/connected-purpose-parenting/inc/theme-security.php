<?php

/**
 * Keeps usernames out of public view. The REST users endpoints only
 * exist for people who are logged in (the editor needs them).
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

add_filter('rest_endpoints', static function (array $endpoints): array {
    if (is_user_logged_in()) {
        return $endpoints;
    }

    foreach (array_keys($endpoints) as $users_route) {
        if (str_starts_with($users_route, '/wp/v2/users')) {
            unset($endpoints[$users_route]);
        }
    }

    return $endpoints;
});
