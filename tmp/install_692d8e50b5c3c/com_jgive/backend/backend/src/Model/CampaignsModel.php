<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Model;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Factory;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Table\Table;

/**
 * Methods supporting a list of cities records.
 *
 * @package     JGive
 * @subpackage  com_jgive
 * @since       1.7
 */
class CampaignsModel extends ListModel
{
	protected $campaignHelper;

	/**
	 * Constructor.
	 *
	 * @param   array  $config  An optional associative array of configuration settings.
	 *
	 * @since   1.7
	 * @see     JController
	 */
	public function __construct($config = array())
	{
		if (empty($config['filter_fields']))
		{
			$config['filter_fields'] = array(
				'id', 'a.id',
				'published', 'a.published',
				'title', 'a.title',
				'start_date', 'a.start_date',
				'end_date', 'a.end_date',
				'goal_amount', 'a.goal_amount',
				'featured', 'a.featured',
				'success_status', 'a.success_status',
				'ordering', 'a.ordering',
			);
		}

		$this->campaignHelper = new campaignHelper;

		parent::__construct($config);
	}

	/**
	 * Method to auto-populate the model state.
	 *
	 * Note. Calling getState in this method will result in recursion.
	 *
	 * @param   string  $ordering   An optional ordering field.
	 * @param   string  $direction  An optional direction (asc|desc).
	 *
	 * @return  void
	 *
	 * @since   1.7
	 */
	protected function populateState($ordering = null, $direction = null)
	{
		$app = Factory::getApplication('administrator');

		$orderCol = $app->getUserStateFromRequest($this->context . '.filter_order', 'filter_order');

		if (!in_array($orderCol, $this->filter_fields))
		{
			$orderCol = 'a.id';
		}

		$this->setState('list.ordering', $orderCol);

		$search = $app->getUserStateFromRequest($this->context . 'filter.filter_search', 'filter_search');
		$this->setState('filter.filter_search', $search);

		$category = $app->getUserStateFromRequest($this->context . '.filter.campaign_category', 'campaign_category', '', 'string');
		$this->setState('filter.campaign_category', $category);

		$published = $app->getUserStateFromRequest($this->context . 'filter.publish_states', 'publish_states', '', 'string');
		$this->setState('filter.publish_states', $published);

		$campaign_type = $app->getUserStateFromRequest($this->context . 'filter.campaign_type', 'campaign_type', '', 'string');
		$this->setState('filter.campaign_type', $campaign_type);

		$campaign_org_ind_type = $app->getUserStateFromRequest($this->context . 'filter.org_ind_type', 'org_ind_type', '', 'string');
		$this->setState('filter.org_ind_type', $campaign_org_ind_type);

		$params = ComponentHelper::getParams('com_jgive');
		$this->setState('params', $params);

		parent::populateState('a.id', 'desc');
	}

	/**
	 * Method to get a store id based on model configuration state.
	 *
	 * This is necessary because the model is used by the component and
	 * different modules that might need different sets of data or different
	 * ordering requirements.
	 *
	 * @param   string  $id  A prefix for the store id.
	 *
	 * @return  string  A store id.
	 *
	 * @since   1.7
	 */
	protected function getStoreId($id = '')
	{
		$id .= ':' . $this->getState('filter.filter_search');
		$id .= ':' . $this->getState('filter.published');

		return parent::getStoreId($id);
	}

	/**
	 * Build an SQL query to load the list data.
	 *
	 * @return  JDatabaseQuery
	 *
	 * @since   1.7
	 */
	protected function getListQuery()
	{
		$db = $this->getDbo();
		$query = $db->getQuery(true);
		$user = Factory::getUser();
		$app = Factory::getApplication();

		$query->select($this->getState('list.select', 'a.*'));
		$query->from('`#__jg_campaigns` AS a');

		$query->select('c.title AS category_title')
			->join('LEFT', '#__categories AS c ON c.id = a.category_id');

		$query->select('u.name AS campaign_creator')
			->join('LEFT', '#__users AS u ON a.creator_id = u.id');

		$query->select('v.vendor_title')
			->join('LEFT', '#__tjvendors_vendors AS v ON a.vendor_id = v.vendor_id');

		$published = ($this->getState('filter.publish_states') != null) ? $this->getState('filter.publish_states'): $this->getState('publishedCampaigns');

		if (is_numeric($published))
		{
			$query->where('a.published = ' . (int) $published);
		}
		elseif ($published === '')
		{
			$query->where('(a.published IN (0, 1))');
		}

		$search = $this->getState('filter.filter_search');

		if (!empty($search))
		{
			if (stripos($search, 'id:') === 0)
			{
				$query->where('a.id = ' . (int) substr($search, 3));
			}
			else
			{
				$search = $db->Quote('%' . $db->escape($search, true) . '%');
				$query->where('( a.title LIKE ' . $search . ' )');
			}
		}

		$search = $this->getState('filter.filter_search');

		$campaign_category = $this->getState('filter.campaign_category');

		if (!empty($campaign_category))
		{
			if (is_numeric($campaign_category))
			{
				// Joomla 6 - Use namespaced CategoryTable
				$cat_tbl = Table::getInstance('CategoryTable', '\\Joomla\\Component\\Categories\\Administrator\\Table\\');

				$cat_tbl->load($campaign_category);
				$rgt = $cat_tbl->rgt;
				$lft = $cat_tbl->lft;
				$baselevel = (int) $cat_tbl->level;
				$query->where('c.lft >= ' . (int) $lft);
				$query->where('c.rgt <= ' . (int) $rgt);
			}
		}

		$campaign_type = $this->getState('filter.campaign_type');

		if (!empty($campaign_type))
		{
			$query->where('a.type = ' . $db->quote($db->escape($campaign_type)));
		}

		$org_ind_type = $this->getState('filter.org_ind_type');

		if (!empty($org_ind_type))
		{
			$query->where('a.org_ind_type = ' . $db->quote($db->escape($org_ind_type)));
		}

		$orderCol = $this->state->get('list.ordering');
		$orderDirn = $this->state->get('list.direction');

		if ($orderCol && $orderDirn)
		{
			$query->order($db->escape($orderCol . ' ' . $orderDirn));
		}

		return $query;
	}

	/**
	 * Method to get a list of campaigns.
	 *
	 * @return  mixed  An array of data items on success, false on failure.
	 *
	 * @since   1.7
	 */
	public function getItems()
	{
		$items = parent::getItems();

		foreach ($items as $item)
		{
			$campaignHelper = new campaignHelper;
			$amounts                = $campaignHelper->getCampaignAmounts($item->id);
			$item->amount_received  = $amounts['amount_received'];
			$item->remaining_amount = $amounts['remaining_amount'];
			$item->donor_count      = $campaignHelper->getCampaignDonorsCount($item->id);
			$item->CampaignState    = $this->getCampaignState((array) $item);
		}

		return $items;
	}

	/**
	 * Function getDonteButtonStatusFlag
	 *
	 * @param   Array  $campaignData  All Campaign data
	 *
	 * @return  Integer  DonteButtonStatusFlag
	 *
	 * @since   2.3.5
	 */
	public function getCampaignState($campaignData)
	{
		$camp_startdate = Factory::getDate($campaignData['start_date'])->Format('Y-m-d H:i:s');
		$camp_enddate   = Factory::getDate($campaignData['end_date'])->Format('Y-m-d H:i:s');
		$curr_date      = Factory::getDate()->Format('Y-m-d H:i:s');

		if ($curr_date < $camp_startdate)
		{
			return -1;
		}
		elseif ($curr_date > $camp_enddate)
		{
			return 0;
		}
		else
		{
			$allow_exceed    = $campaignData['allow_exceed']? $campaignData['allow_exceed']: '0';

			$max_donors      = $campaignData['max_donors']? $campaignData['max_donors']: '0';

			$goal_amount     = $campaignData['goal_amount'];

			$amount_received = $campaignData['amount_received'];

			if ($allow_exceed == '0' && $goal_amount <= $amount_received)
			{
				return 0;
			}

			if ($max_donors != '0' && ($max_donors <= $campaignData['donor_count']))
			{
				return 0;
			}

			return 1;
		}
	}

	/**
	 * Method to get a list of Active campaigns data.
	 *
	 * @return  Array|Object  An object of data items on success, false on failure.
	 *
	 * @since   2.3.5
	 */
	public function getActiveCampaigns()
	{
		$items = $this->getItems();

		if (!empty($items))
		{
			foreach ($items as $key => $item)
			{
				if ($item->CampaignState == '0' || $item->CampaignState == '-1')
				{
					unset($items[$key]);
				}
			}
		}

		$updatedItems = array_values($items);

		return $updatedItems;
	}
}

