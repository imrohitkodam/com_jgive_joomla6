<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Table;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Table\Table;

/**
 * Donor Table class.
 *
 * @since  2.2.0
 */
class DonorTable extends Table
{
	/**
	 * Donor type (ind/org)
	 *
	 * @var    string
	 * @since  2.5.0
	 */
	public $donor_type = '';

	/**
	 * Constructor
	 *
	 * @param   JDatabaseDriver  &$db  Database connector object
	 *
	 * @since   2.2.0
	 */
	public function __construct(&$db)
	{
		parent::__construct('#__jg_donors', 'id', $db);
	}

	/**
	 * Overloaded check function
	 *
	 * @return  boolean
	 *
	 * @see     JTable::check
	 *
	 * @since   2.2.0
	 */
	public function check()
	{
		$params               = ComponentHelper::getParams('com_jgive');
		$showSelectedFields   = $params->get('show_selected_fields_on_donation', '', 'STRING');
		$donationFieldsToShow = $params->get('donationfield', array(), 'ARRAY');
		$quick_donation       = $params->get('quick_donation', 0, 'int');
		$requiredFieldsArray  = array();

		if ($this->donor_type === 'org' && $this->donor_type != '')
		{
			$requiredFieldsArray  = array('org_name');
		}

		$requiredFieldsArray  = array_combine($requiredFieldsArray, $requiredFieldsArray);

		if (empty($requiredFieldsArray))
		{
			return true;
		}

		if (!empty($donationFieldsToShow))
		{
			foreach ($donationFieldsToShow as $df)
			{
				unset($requiredFieldsArray[$df]);
			}
		}

		if (!$quick_donation)
		{
			foreach ($requiredFieldsArray as $rf)
			{
				if ($showSelectedFields && !empty($donationFieldsToShow))
				{
					if (!in_array($this->{$rf}, $donationFieldsToShow) && trim($this->{$rf}) == '')
					{
						return false;
					}
				}
				else
				{
					if (trim($this->{$rf}) == '')
					{
						return false;
					}
				}
			}
		}

		return true;
	}
}

