<?php
$script = basename($_SERVER['SCRIPT_NAME'] ?? '', '.php');
$currentPage = ($script === 'index' || $script === '') ? '/' : "/{$script}.html";

$pages = [
    '/a_different_lowestoft.html' => [
        'title' => 'Some Missing Features of a Grand Old Town',
        'link' => 'A Different Lowestoft',
    ],
    '/smile_from_lowestoft.html' => [
        'title' => 'A celebration of bygone scenes, achievements and features',
        'link' => 'A Smile From Old Lowestoft',
    ],
    '/brooke_of_lowestoft.html' => [
        'title' => 'The First Eighty Years',
        'link' => 'Brooke of Lowestoft',
    ],
    '/eastern_coach_works.html' => [
        'title' => 'The East Anglian bus and coach builder',
        'link' => 'Coachwork by Eastern Coachworks',
    ],
    '/coastal_contrasts_lowestoft.html' => [
        'title' => 'Bygone Scenes along the Coast: Corton – Lowestoft – Pakefield – Kessingland',
        'link' => 'Coastal Contrasts around Lowestoft',
    ],
    '/changing_lowestoft.html' => [
        'title' => 'Memories and bygones',
        'link' => 'Changing Lowestoft',
    ],
    '/cooperative_pride_capability.html' => [
        'title' => 'Co-operative Wholesale Society - Canning and Preserved Food Factories - Lowestoft',
        'link' => 'Co-operative Pride and Capability',
    ],
    '/dockside_delights.html' => [
        'title' => 'Dock, Harbour and Seaside Scenes by the Celebrated Lowestoft Photographer Ernest Graystone',
        'link' => 'Dockside Delights',
    ],
    '/greetings_from_lowestoft.html' => [
        'title' => 'A picture book of old postcards and photographs',
        'link' => 'Greetings From Lowestoft',
    ],
    '/herrings_drifters_prunier_trophy.html' => [
        'title' => 'Aspects of the vanished herring fishing industry at Great Yarmouth, Lowestoft and Southwold',
        'link' => 'Herrings, Drifters and the Prunier Trophy',
    ],
    '/lowestoft_antiquity.html' => [
        'title' => 'A Picture Book of Once Familiar Scenes',
        'link' => 'Lowestoft Antiquity',
    ],
    '/lowestoft_corporation_transport.html' => [
        'title' => 'Bygone Town Scenes',
        'link' => 'Lowestoft Corporation Transport',
    ],
    '/lowestoft_fishing_vessels.html' => [
        'title' => 'Wrecked, Sunk and Missing Vessels of the Lowestoft Fleet',
        'link' => 'Lowestoft Fishing Vessels Remembered 1939 - 1991',
    ],
    '/rails_to_the_coast.html' => [
        'title' => 'East Anglian Seaside Stations, Sheds and Rail Links-Great Yarmouth and Lowestoft',
        'link' => 'Rails To The Coast',
    ],
    '/railways_of_suffolk.html' => [
        'title' => 'The county\'s rail network',
        'link' => 'Railways Of Suffolk',
    ],
    '/boston_putford.html' => [
        'title' => 'Fishing and Offshore Support from Great Yarmouth and Lowestoft',
        'link' => 'The Boston Putford Story',
    ],
    '/the_lowestoft_train.html' => [
        'title' => 'The railway at Lowestoft and scenes on the lines to Norwich, Ipswich and Great Yarmouth',
        'link' => 'The Lowestoft Train',
    ],
    '/the_yarmouth_train.html' => [
        'title' => 'The Railway at Gt. Yarmouth and scenes on the lines to Norwich, Lowestoft, Melton Constable and Ipswich',
        'link' => 'The Yarmouth Train',
    ],
    '/about_author.html' => [
        'title' => 'Malcolm R. White - Author and publisher of Coastal and Maritime books',
        'link' => 'About The Author',
    ],
    '/ordering_and_contact_details.html' => [
        'title' => 'All books mentioned on this web site are available from Coastal Publications',
        'link' => 'Ordering & Contact Details',
    ],
    '/' => [
        'title' => 'Home',
        'link' => 'Home',
    ],
];
?>
<div id="menu">
  <ul>
    <?php foreach ($pages as $url => $page): ?>
      <li<?= ($currentPage ?? '') === $url ? ' class="selected"' : '' ?>>
        <a href="<?= $url ?>" title="<?= htmlspecialchars($page['title']) ?>"><?= htmlspecialchars($page['link']) ?></a>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
