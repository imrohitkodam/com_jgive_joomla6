<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Table;

use Joomla\CMS\Table\Table;

/**
 * Featured Table class.
 *
 * @since  1.6
 */
class DonationsTable extends Table
{
	/**
	 * Constructor
	 *
	 * @param   JDatabaseDriver  &$db  Database connector object
	 *
	 * @since   1.6
	 */
	public function __construct(&$db)
	{
		parent::__construct('#__jg_donations', 'id', $db);
	}

	/**
	 * Overloaded bind function to pre-process the params.
	 *
	 * @param   array  $array   Named array
	 * @param   mixed  $ignore  Optional array or list of parameters to ignore
	 *
	 * @return  null|string  null is operation was satisfactory, otherwise returns an error
	 *
	 * @see     JTable:bind
	 * @since   1.5
	 */
	public function bind($array, $ignore = '')
	{
		if (!isset($array['comment']) || empty($array['comment']))
		{
			$array['comment'] = 0;
		}
		
		if (!isset($array['recurring_count']) || empty($array['recurring_count']))
		{
			$array['recurring_count'] = 0;
		}

		return parent::bind($array, $ignore);
	}
}

