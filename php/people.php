<?php
// Our team: shown on people.php, edited in the admin (People). Table: db/people.sql. Needs php/seo.php.

/** Everybody in the order of the page. Throws mysqli_sql_exception when the table is missing. */
function people_read(mysqli $conn, bool $visibleOnly = false): array
{
    $where = $visibleOnly ? 'WHERE visible = 1' : '';
    return $conn->query("SELECT * FROM people $where ORDER BY position, id")->fetch_all(MYSQLI_ASSOC);
}

/** People for the public page. A database problem leaves the list empty, the rest of the page works. */
function people_visible(): array
{
    try {
        return people_read(site_db(), true);
    } catch (Throwable $e) {
        error_log('People not loaded: ' . $e->getMessage());
        return [];
    }
}

/** Name tag of a person: the end of links such as people#vilem-umlauf. */
function person_tag(array $person): string
{
    return ($person['nametag'] ?? '') !== '' ? $person['nametag'] : seo_slug($person['name']);
}

function person_html(array $person, string $lang): string
{
    $e = fn(string $text) => htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    $contacts = [];
    if ($person['phone'] !== '') {
        $contacts[] = '<span class="text_subtitle_2">M:</span> ' . $e($person['phone']);
    }
    if ($person['email'] !== '') {
        // Written by JavaScript, so robots collecting addresses do not find it
        $contacts[] = '<span class="text_subtitle_2">E:</span> <span data-email="' . base64_encode($person['email']) . '">[javascript protected email address]</span>';
    }
    if ($person['web'] !== '') {
        $label = rtrim(preg_replace('~^https?://(www\.)?~i', '', $person['web']), '/');
        $contacts[] = '<span class="text_subtitle_2">W:</span> <a target="_blank" rel="noopener" href="' . $e($person['web']) . '">' . $e($label) . '</a>';
    }
    $image = $person['image_path'] ?: '/images/anonymous_profile.jpg';

    return '
						<div class="two_third" id="' . person_tag($person) . '">
							<div class="block_testimonials_1">
								<div class="content">' . $person[$lang === 'en' ? 'text_EN' : 'text_CZ'] . '</div>
								<div class="clearboth"></div>
							</div>
						</div>
						<div class="one_third last">
							<div class="block_testimonials_1">
								<div class="avatar"><img src="' . $e($image) . '" alt="' . $e($person['name']) . '"></div>
								<div class="content">
									<div class="author"><p>' . $e($person['name']) . '<br><span class="position">' . $e($person['job']) . '</span></p></div>
									<br>
									' . implode("<br>\n\t\t\t\t\t\t\t\t\t", $contacts) . '
								</div>
								<div class="clearboth"></div>
							</div>
						</div>
						<div class="clearboth"></div>
						<div class="line_1" style="margin:0px 0px 31px;"></div>
';
}
