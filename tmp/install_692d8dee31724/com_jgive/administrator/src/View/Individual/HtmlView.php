<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\View\Individual;

use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Factory;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Toolbar\ToolbarHelper;

/* TODO: autoload via PSR-4, removed legacy JLoader::import call. Original: JLoader::import(); */

/**
 * Individual view class.
 *
 * @package  JGive
 * @since    2.3.0
 */
class IndividualHtmlView extends HtmlView
{
	public $form = null;

	protected $item;

	protected $params;

	protected $default_country;

	protected $countries;

	protected $tmpl;

	protected $user;

	/**
	 * Display the Individual form view
	 *
	 * @param   string  $tpl  The name of the template file to parse; automatically searches through the template paths.
	 *
	 * @return  void
	 */
	public function display($tpl = null)
	{
		$app = Factory::getApplication();
		$this->form            = $this->get('Form');
		$this->item            = $this->get('Item');

		$this->params          = ComponentHelper::getParams('com_jgive');
		$this->default_country = $this->params->get('default_country');
		$this->tmpl            = $app->input->get('tmpl', '', 'STRING');
		$this->user            = Factory::getUser();
		$jgiveFrontendHelper = new jgiveFrontendHelper;
		$this->countries     = $jgiveFrontendHelper->getCountries();


		$this->addToolBar();
		$this->_setToolBar();

		parent::display($tpl);
	}

	/**
	 * Add the page title and toolbar.
	 *
	 * @return  void
	 *
	 * @since   2.3.0
	 */
	protected function addToolBar()
	{
		$input = Factory::getApplication()->input;

		$input->set('hidemainmenu', true);

		$isNew = ($this->item->id == 0);

		ToolbarHelper::apply('individual.apply');
		ToolbarHelper::save('individual.save');
		ToolbarHelper::save2new('individual.save2new');
		ToolbarHelper::cancel(
			'individual.cancel',
			$isNew ? 'JTOOLBAR_CANCEL' : 'JTOOLBAR_CLOSE'
		);
	}

	/**
	 * Function to set tool bar.
	 *
	 * @return void
	 *
	 * @since	1.8
	 */
	public function _setToolBar()
	{
		$title = ($this->item->id == 0) ? Text::_('COM_JGIVE_NEW_INDIVIDUAL'): Text::_('COM_JGIVE_EDIT_INDIVIDUAL');

		ToolbarHelper::title(Text::_("COM_JGIVE") . ": " . $title, 'pencil.png');
		ToolbarHelper::preferences('com_jgive');
	}
}

