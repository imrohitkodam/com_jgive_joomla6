<?php
declare(strict_types=1);
namespace TechJoomla\Component\Jgive\Administrator\Model;

/**
 * @package     JGive
 * @subpackage  com_jgive
 *
 * @author      Techjoomla <extensions@techjoomla.com>
 * @copyright   Copyright (C) 2009 - 2020 Techjoomla. All rights reserved.
 * @license     http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 */

// No direct access
defined("_JEXEC") or die();

use Joomla\CMS\Factory;
use Joomla\Utilities\ArrayHelper;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

include_once JPATH_SITE . '/components/com_tjvendors/includes/tjvendors.php';

/**
 * Organizations Model
 *
 * @since  2.3.0
 */
class OrganizationsModel extends ListModel
{
	/**
	 * Constructor.
	 *
	 * @param   array  $config  An optional associative array of configuration settings.
	 *
	 * @since   2.3.0
	 */
	public function __construct($config = array())
	{
		if (empty($config['filter_fields']))
		{
			$config['filter_fields'] = array(
				'id','a.id',
				'name','a.name',
				'email','a.email',
				'phone','a.phone',
				'taxnumber','a.taxnumber',
				'website','a.website',
				'published','a.published',
				'vendor_id','a.vendor_id',
				'search',
				'contact_name'
			);
		}

		parent::__construct($config);
	}

	/**
	 * Method to auto-populate the model state.
	 *
	 * Note. Calling getState in this method will result in recursion.
	 *
	 * @param   string  $ordering   Elements order
	 * @param   string  $direction  Order direction
	 *
	 * @return  void
	 *
	 * @throws Exception
	 */
	protected function populateState($ordering = 'id', $direction = 'desc')
	{
		$app  = Factory::getApplication();

		if ($filters = $app->getUserStateFromRequest($this->context . '.filter', 'filter', null, 'array'))
		{
			foreach ($filters as $name => $value)
			{
				$this->setState('filter.' . $name, $value);
			}
		}

		parent::populateState($ordering, $direction);
	}

	/**
	 * Method to build an SQL query to load the list data.
	 *
	 * @return      string  An SQL query
	 */
	protected function getListQuery()
	{
		$app   = Factory::getApplication();
		$user  = Factory::getUser();
		$db    = $this->getDatabase();
		$query = $db->getQuery(true);

		$query->select('a.*');
		$query->select(
						array('c.id as contact_id', 'c.first_name as contact_firstname', 'c.last_name as contact_lastname',
						'c.email as contact_email', 'c.phone as contact_phone'
						)
					);
		$query->select('d.country');
		$query->select('e.region');
		$query->select('f.city');
		$query->from($db->quoteName('#__jg_organizations', 'a'));
		$query->join(
						'LEFT', $db->quoteName('#__jg_organization_contacts', 'b') .
						' ON (' . $db->quoteName('a.id') . ' = ' . $db->quoteName('b.organization_id') . ')'
					);
		$query->join('LEFT', $db->quoteName('#__jg_individuals', 'c') . ' ON (' . $db->quoteName('b.individual_id') . ' = ' . $db->quoteName('c.id') . ')');
		$query->join('LEFT', $db->quoteName('#__tj_country', 'd') . ' ON (' . $db->quoteName('a.country') . ' = ' . $db->quoteName('d.id') . ')');
		$query->join('LEFT', $db->quoteName('#__tj_region', 'e') . ' ON (' . $db->quoteName('a.region') . ' = ' . $db->quoteName('e.id') . ')');
		$query->join('LEFT', $db->quoteName('#__tj_city', 'f') . ' ON (' . $db->quoteName('a.city') . ' = ' . $db->quoteName('f.id') . ')');

		// Filter by word provided in search box
		$search     = $this->getState('filter.search');
		$ajaxSearch = $this->getState('search');
		$published  = $this->getState('published');

		if (!empty($ajaxSearch))
		{
			if (stripos($ajaxSearch, 'id:') === 0)
			{
				$query->where('a.id = ' . (int) substr($ajaxSearch, 3));
			}
			else
			{
				$search = $db->quote('%' . $db->escape($ajaxSearch, true) . '%');
				$query->where('(a.name LIKE ' . $search . ' OR a.email LIKE ' . $search . ' OR a.phone LIKE ' . $search . ')');
			}
		}
		elseif (!empty($search))
		{
			if (stripos($search, 'id:') === 0)
			{
				$query->where('a.id = ' . (int) substr($search, 3));
			}
			else
			{
				$search = $db->quote('%' . $db->escape($search, true) . '%');
				$query->where('(a.name LIKE ' . $search . ' OR a.email LIKE ' . $search . ' OR a.phone LIKE ' . $search . ')');
			}
		}

		if ($published !== null && $published !== '')
		{
			$query->where('a.published = ' . (int) $published);
		}

		// Add the list ordering clause.
		$orderCol  = $this->state->get('list.ordering', 'a.id');
		$orderDirn = $this->state->get('list.direction', 'desc');

		if ($orderCol && $orderDirn)
		{
			$query->order($db->escape($orderCol . ' ' . $orderDirn));
		}

		return $query;
	}
}
