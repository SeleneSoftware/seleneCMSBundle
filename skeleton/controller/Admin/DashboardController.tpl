<?php

namespace __NAMESPACE__\Controller\Admin;

use Selene\CMSBundle\Controller\Admin\DashboardController as SeleneDashboardController;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Serves /admin. The attribute protects this page only: keep the ^/admin access_control rule as well.
 */
#[IsGranted('ROLE_ADMIN')]
class DashboardController extends SeleneDashboardController
{
}
