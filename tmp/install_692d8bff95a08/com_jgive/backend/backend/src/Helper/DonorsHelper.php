<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Helper;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;

/**
 * Donors helper.
 *
 * @since  1.6
 */
class JGiveHelpersDonorsHelper
{
	/**
	 * Configure the Linkbar.
	 *
	 * @param   string  $vName  string
	 *
	 * @return void
	 */
	public static function addSubmenu($vName = '')
	{
		JHtmlSidebar::addEntry(
			Text::_('COM_JGIVE_CAMPAIGNS_DONORS'),
			'index.php?option=com_jgive&view=donors',
			$vName == 'donors'
		);

		JHtmlSidebar::addEntry(
			Text::_('COM_JGIVE_CAMPAIGNS_DONORS'),
			'index.php?option=com_jgive&view=donors',
			$vName == 'donors'
		);
	}

	/**
	 * Gets the files attached to an item
	 *
	 * @param   int     $pk     The item's id
	 *
	 * @param   string  $table  The table's name
	 *
	 * @param   string  $field  The field's name
	 *
	 * @return  array  The files
	 */
	public static function getFiles($pk, $table, $field)
	{
		$db = Factory::getContainer()->get(DatabaseInterface::class);
		$query = $db->getQuery(true);

		$query
			->select($field)
			->from($table)
			->where('id = ' . (int) $pk);

		$db->setQuery($query);

		return explode(',', $db->loadResult());
	}

	/**
	 * Gets a list of the actions that can be performed.
	 *
	 * @return    JObject
	 *
	 * @since    1.6
	 */
	public static function getActions()
	{
		$user   = Factory::getUser();
		$result = new \stdClass;

		$assetName = 'com_jgive';

		$actions = array(
			'core.admin', 'core.manage', 'core.create', 'core.edit', 'core.edit.own', 'core.edit.state', 'core.delete'
		);

		foreach ($actions as $action)
		{
			$result->$action = $user->authorise($action, $assetName);
		}

		return $result;
	}
}

