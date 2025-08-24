<?php
/**
 * Plugin Name: Multisite User Sync (auto + backfill)
 * Description: Автодобавление новых пользователей на выбранные сайты + кнопка для разовой досинхронизации существующих.
 */

// === НАСТРОЙКИ ===
// Укажите блоги, куда надо добавлять пользователей (оставьте пустым, чтобы добавить на все сайты сети)
const MSUS_TARGET_BLOG_IDS = []; // пример: [2,3,5]

// Роль по умолчанию на целевых сайтах:
const MSUS_DEFAULT_ROLE = 'subscriber'; // для WooCommerce можно 'customer'

// (необязательно) карта ролей: глобальная_роль => роль_на_сайте
const MSUS_ROLE_MAP = [
    'customer'  => 'customer',
    'subscriber'=> 'subscriber',
    'contributor' => 'contributor',
    // ...
];

// Вернёт ID сайтов-назначений.
function msus_get_target_blog_ids(): array {
    if (!empty(MSUS_TARGET_BLOG_IDS)) {
        return array_map('intval', MSUS_TARGET_BLOG_IDS);
    }
    $ids = [];
    foreach (get_sites(['number' => 0]) as $site) {
        $ids[] = (int) $site->blog_id;
    }
    return $ids;
}

// Определяем роль для конкретного пользователя.
function msus_pick_role_for_user(int $user_id): string {
    $user = get_userdata($user_id);
    if ($user && !empty($user->roles)) {
        foreach ($user->roles as $global_role) {
            if (isset(MSUS_ROLE_MAP[$global_role])) {
                return MSUS_ROLE_MAP[$global_role];
            }
        }
    }
    return MSUS_DEFAULT_ROLE;
}

// Добавляет пользователя на набор сайтов (пропуская те, где он уже есть).
function msus_add_user_to_sites(int $user_id, array $blog_ids = []) {
    $role = msus_pick_role_for_user($user_id);
    $blog_ids = $blog_ids ?: msus_get_target_blog_ids();

    foreach ($blog_ids as $blog_id) {
        // Не трогаем основной сайт, если вы этого не хотите — просто уберите условие ниже.
        // if ((int)$blog_id === (int)get_network()->site_id) continue;

        if (!is_user_member_of_blog($user_id, $blog_id)) {
            add_user_to_blog($blog_id, $user_id, $role);
        }
    }
}

// Автосинхрон при создании пользователя в сети
add_action('wpmu_new_user', function($user_id) {
    msus_add_user_to_sites((int)$user_id);
});

// На всякий случай перехват обычной регистрации (если какая-то форма создаёт локально)
add_action('user_register', function($user_id) {
    // В мультисайте user_register тоже стреляет — но лишним не будет.
    msus_add_user_to_sites((int)$user_id);
}, 20);

// ——— Админ-кнопка для разовой досинхронизации существующих пользователей ———
add_action('network_admin_menu', function() {
    add_menu_page(
        'User Sync',
        'User Sync',
        'manage_network',
        'msus-sync',
        function() {
            if (!current_user_can('manage_network')) {
                wp_die('Forbidden');
            }
            if (isset($_POST['msus_backfill']) && check_admin_referer('msus_backfill')) {
                $users = get_users(['fields' => 'ID']);
                foreach ($users as $uid) {
                    msus_add_user_to_sites((int)$uid);
                }
                echo '<div class="updated"><p>Готово: все существующие пользователи досинхронизированы.</p></div>';
            }
            echo '<div class="wrap"><h1>Multisite User Sync</h1>';
            echo '<form method="post">';
            wp_nonce_field('msus_backfill');
            submit_button('Досинхронизировать существующих пользователей', 'primary', 'msus_backfill');
            echo '</form></div>';
        }
    );
});
