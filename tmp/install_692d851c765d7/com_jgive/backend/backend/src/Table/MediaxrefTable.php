<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Table;

use Joomla\CMS\Table\Table;

/**
 * Media xref Table class.
 *
 * @since  2.1
 */
class MediaXrefTable extends Table
{
	/**
	 * Constructor
	 *
	 * @param   JDatabaseDriver  &$db  Database connector object
	 *
	 * @since   2.0
	 */
	public function __construct(&$db)
	{
		parent::__construct('#__tj_media_files_xref', 'id', $db);
	}
}

