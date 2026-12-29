<?php
// Main menu of the public pages. Before including it a page can set
// $menuPage: the marked item, for example 'SERVICES' (see MENU_* in languages/lang.*.php),
// $otherLanguage: address of this page in the other language, otherwise it is the homepage.
$menuItem = function (string $name, string $text, string $sub = '') use ($lang): string {
    return '<a href="' . $lang["MENU_LINK_$name"] . '">' . $lang["MENU_$text"] . ($sub ? '<span class="subtext">' . $lang["MENU_SUB_$sub"] . '</span>' : '') . '</a>';
};
$menuClass = fn(string $name): string => ($menuPage ?? '') === $name ? ' class="current_page_item"' : '';
?>
<nav class="main_menu">
    <ul>
        <?php foreach (['HOME' => 'HOME', 'SERVICES' => 'SERVICES', 'PRODUCTS' => 'PRODUCTS', 'PARTNERS' => 'PARTNERS', 'PEOPLE' => 'PEOPLE', 'CONTACTS' => 'ABOUT_US'] as $menuName => $menuText): ?>
        <li<?php echo $menuClass($menuName); ?>><?php echo $menuItem($menuName, $menuText, $menuText); ?>
            <?php if ($menuName === 'PRODUCTS'): ?>
            <ul>
                <li><?php echo $menuItem('ARIS', 'ARIS'); ?></li>
                <li><?php echo $menuItem('ZOTY', 'ZOTY'); ?></li>
                <li><?php echo $menuItem('DATALINK', 'DATALINK'); ?></li>
            </ul>
            <?php elseif ($menuName === 'PEOPLE' && isset($lang['MENU_LINK_CARRIER']) && career_visible()): ?>
            <ul>
                <li><?php echo $menuItem('CARRIER', 'CARRIER'); ?></li>
            </ul>
            <?php endif; ?>
        </li>
        <?php endforeach; ?>
        <li><a href="<?php echo htmlspecialchars($otherLanguage ?? $lang['MENU_LINK_HOMEPAGE_EN']); ?>"><?php echo $lang['MENU_LANG']; ?><span class="subtext"><?php echo $lang['MENU_SUB_LANG']; ?></span></a></li>
    </ul>
</nav>
