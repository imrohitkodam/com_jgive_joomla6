<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Table;

use Joomla\CMS\Table\Table;

/**
 * JTable class for Campaign.
 *
 * @package     JGive
 * @subpackage  com_jgive
 * @since       2.2.0
 */
class reportTable extends Table
{
	public $alias;

	/**
	 * Constructor
	 *
	 * @param   JDatabaseDriver  &$_db  Database connector object
	 *
	 * @since 2.2.0
	 */
	public function __construct (&$_db)
	{
		parent::__construct('#__jg_reports', 'id', $_db);
	}
}

