<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Table;

use Joomla\CMS\Table\Table;

/**
 * Media Table class.
 *
 * @since  2.1
 */
class MediaTable extends Table
{
	/**
	 * Constructor
	 *
	 * @param   JDatabaseDriver  &$db  Database connector object
	 *
	 * @since   2.1
	 */
	public function __construct(&$db)
	{
		parent::__construct('#__tj_media_files', 'id', $db);
	}
}

