<?php
Kirby::plugin('tan3/edit-button', [
  'routes' => [
    [
      'pattern' => 'check-auth',
      'action'  => function () {
        $kirby = kirby();
        $user  = $kirby->user();
        $pageId = get('id');
        $targetPage = page($pageId);

        if ($user && $user->hasPanelAccess() && $targetPage) {
          return [
            'isLoggedIn' => true,
            'editUrl'    => $targetPage->panel()->url()
          ];
        }

        return ['isLoggedIn' => false];
      }
    ],
  ],
  'snippets' => [
    'edit-button' => __DIR__ . '/snippets/edit-button.php'
  ]
]);
