<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Table;

use Joomla\CMS\Table\Table;

/**
 * JTable class for Campaign.
 *
 * @package     JGive
 * @subpackage  com_jgive
 * @since       2.3
 */
class OrganizationContactsTable extends Table
{
	public $alias;

	/**
	 * Constructor
	 *
	 * @param   JDatabaseDriver  &$_db  Database connector object
	 *
	 * @since 1.7
	 */
	public function __construct (&$_db)
	{
		parent::__construct('#__jg_organization_contacts', 'id', $_db);
	}
}

