<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Controller;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;

/**
 * Installer Database Controller
 *
 * @since  2.0
 */
class MigrationController extends BaseController
{
	/**
	 * Function to migrate media data
	 *
	 * @return  void
	 *
	 * @since   2.0
	 */
	public function migrateMedia()
	{
		$jgiveMigrationModel = $this->getModel('migration');

		$result = $jgiveMigrationModel->migrateMedia();

		echo new JsonResponse($result);
	}

	/**
	 * Function to migrate media data
	 *
	 * @return  void
	 *
	 * @since   2.0
	 */
	public function migrateActivities()
	{
		$jgiveMigrationModel = $this->getModel('migration');

		$result = $jgiveMigrationModel->migrateActivities();

		echo new JsonResponse($result);
	}
}

