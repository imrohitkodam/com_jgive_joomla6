<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Controller;

use Joomla\CMS\MVC\Controller\FormController;


/**
 * Donor controller class.
 *
 * @since  1.6
 */
class DonorsControllerDonorController extends FormController
{
	protected $view_list;

	/**
	 * Constructor
	 *
	 * @throws Exception
	 */
	public function __construct()
	{
		$this->view_list = 'donors';
		parent::__construct();
	}
}

