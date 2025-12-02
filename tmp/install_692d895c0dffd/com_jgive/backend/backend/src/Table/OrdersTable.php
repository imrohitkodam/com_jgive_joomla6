<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Table;

use Joomla\CMS\Table\Table;

/**
 * Orders Table class
 *
 * @since  0.0.1
 */
class OrdersTable extends Table
{
	/**
	 * Constructor
	 *
	 * @param   JDatabaseDriver  &$_db  A database connector object
	 */
	public function __construct(&$_db)
	{
		parent::__construct('#__jg_orders', 'id', $_db);
	}
}

