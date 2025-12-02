<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\View\Donors;

use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Toolbar\ToolbarHelper;

jimport('techjoomla.tjtoolbar.button.csvexport');

/**
 * View class for a list of Donors.
 *
 * @since  1.6
 */
class DonorsHtmlView extends HtmlView
{
	protected $items;

	protected $pagination;

	protected $state;

	/**
	 * Display the view
	 *
	 * @param   string  $tpl  Template name
	 *
	 * @return void
	 *
	 * @throws Exception
	 */
	public function display($tpl = null)
	{
		$mainframe = Factory::getApplication();
		$user      = Factory::getUser();

		$this->jgiveFrontendHelper = new jgiveFrontendHelper;

		$this->input = Factory::getApplication()->input;
		$layout = $this->input->get('layout', 'default');
		$this->setLayout($layout);

		if (!Factory::getUser($user->id)->authorise('core.manage', 'com_jgive'))
		{
			$mainframe->enqueueMessage(Text::_('COM_JGIVE_AUTH_ERROR'), 'error');

			return false;
		}

		$this->singleCampaignItemid = $this->jgiveFrontendHelper->getItemId('index.php?option=com_jgive&view=campaign&layout=default');

		$this->state = $this->get('State');
		$this->items = $this->get('Items');

		$this->pagination = $this->get('Pagination');

		$this->filterForm = $this->get('FilterForm');

		$this->activeFilters = $this->get('ActiveFilters');

		if (count($errors = $this->get('Errors')))
		{
			throw new Exception(implode("\n", $errors));
		}

		$JgiveHelper = new JgiveHelper;
		$JgiveHelper->addSubmenu('donors');

		$this->addToolbar();

		$this->sidebar = \Joomla\CMS\HTML\Helpers\Sidebar::render();
		parent::display($tpl);
	}

	/**
	 * Add the page title and toolbar.
	 *
	 * @return void
	 *
	 * @since    1.6
	 */
	protected function addToolbar()
	{
				$state = $this->get('State');
		$canDo = JGiveHelpersDonors::getActions();
		$bar    = Toolbar::getInstance('toolbar');

		ToolbarHelper::title(Text::_("COM_JGIVE") . ": " . Text::_('COM_JGIVE_TITLE_DONORS'), 'list');

		$formPath = JPATH_COMPONENT_ADMINISTRATOR . '/views/donor';

		if (count($this->items) > 0 && $canDo->get('core.create'))
		{
			ToolbarHelper::custom('donors.redirectToMassmailing', 'mail.png', '', Text::_('COM_JGIVE_EMAIL_TO_DONORS'));

			$message = array();
			$message['success'] = Text::_("COM_JGIVE_EXPORT_FILE_SUCCESS");
			$message['error'] = Text::_("COM_JGIVE_EXPORT_FILE_ERROR");
			$message['inprogress'] = Text::_("COM_JGIVE_EXPORT_FILE_NOTICE");

			$bar->appendButton('CSVExport', $message);
		}

		if ($canDo->get('core.admin'))
		{
			ToolbarHelper::preferences('com_jgive');
		}

		\Joomla\CMS\HTML\Helpers\Sidebar::setAction('index.php?option=com_jgive&view=donors');

		$this->extra_sidebar = '';
	}

	/**
	 * Method to order fields
	 *
	 * @return void
	 */
	protected function getSortFields()
	{
		return array
		(
			'a.`id`' => Text::_('JGRID_HEADING_ID'),
			'a.`ordering`' => Text::_('JGRID_HEADING_ORDERING'),
			'a.`state`' => Text::_('JSTATUS'),
			'a.`first_name`' => Text::_('COM_JGIVE_DONORS_FIRST_NAME'),
			'a.`last_name`' => Text::_('COM_JGIVE_DONORS_LAST_NAME'),
			'a.`address`' => Text::_('COM_JGIVE_DONORS_ADDRESS'),
			'a.`address2`' => Text::_('COM_JGIVE_DONORS_ADDRESS2'),
			'a.`city`' => Text::_('COM_JGIVE_DONORS_CITY'),
			'a.`country`' => Text::_('COM_JGIVE_DONORS_COUNTRY'),
			'a.`zip`' => Text::_('COM_JGIVE_DONORS_ZIP'),
			'a.`phone`' => Text::_('COM_JGIVE_DONORS_PHONE'),
			'a.`user_id`' => Text::_('COM_JGIVE_DONORS_USER_ID'),
			'a.`campaign_id`' => Text::_('COM_JGIVE_DONORS_CAMPAIGN_ID'),
			'a.`email`' => Text::_('COM_JGIVE_DONORS_EMAIL'),
		);
	}
}

