<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Controller;

use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Factory;
use Joomla\CMS\Log\Log;
use Joomla\Utilities\ArrayHelper;


/**
 * Lengths list controller class.
 *
 * @package     JGive
 * @subpackage  com_jgive
 * @since       1.7
 */
class JgivelistController extends AdminController
{
	/**
	 * Constructor.
	 *
	 * @param   array  $config  An optional associative array of configuration settings.
	 *
	 * @see     JController
	 * @since   1.6
	 */
	public function __construct($config = array())
	{
		parent::__construct($config);

		$this->registerTask('unfeatured', 'featured');
	}

	/**
	 * Method to publish records.
	 *
	 * @return void
	 *
	 * @since 1.7
	 */
	public function publish()
	{
		Session::checkToken() or jexit(Text::_('JINVALID_TOKEN'));

		$cid = Factory::getApplication()->input->get('cid', array(), 'array');

		$data = array(
			'publish' => 1,
			'unpublish' => 0,
			'archive' => 2,
			'trash' => -2,
			'report' => -3
		);

		$task = $this->getTask();
		$value = ArrayHelper::getValue($data, $task, 0, 'int');

		$controllerName = get_called_class();
		$controllerName = str_split($controllerName, strlen('JgiveController'));
		$currentController = $controllerName[1];
		$currentListView = strtolower($currentController);

		$singular_name = Text::_('COM_JGIVE_SINGULAR_' . strtoupper($currentController));
		$plural_name   = Text::_('COM_JGIVE_PLURAL_' . strtoupper($currentController));

		if (empty($cid))
		{
			Log::add(Text::sprintf('COM_JGIVE_NO_ITEMS_SELECTED', $plural_name), Log::WARNING, 'jerror');
		}
		else
		{
			$model = $this->getModel();

			ArrayHelper::toInteger($cid);

			try
			{
				$model->publish($cid, $value);
				$count = count($cid);

				if ($count > 1)
				{
					if ($value === 1)
					{
						$ntext = Text::sprintf('COM_JGIVE_N_CAMPAIGNS_PUBLISHED', $count, $plural_name);
					}
					elseif ($value === 0)
					{
						$ntext = Text::sprintf('COM_JGIVE_N_CAMPAIGNS_UNPUBLISHED', $count, $plural_name);
					}
					elseif ($value == 2)
					{
						$ntext = Text::sprintf('COM_JGIVE_N_ITEMS_ARCHIVED', $count, $plural_name);
					}
					else
					{
						$ntext = Text::sprintf('COM_JGIVE_N_ITEMS_TRASHED', $count, $plural_name);
					}
				}
				else
				{
					if ($value === 1)
					{
						$ntext = Text::sprintf('COM_JGIVE_N_ITEMS_PUBLISHED', $count, $singular_name);
					}
					elseif ($value === 0)
					{
						$ntext = Text::sprintf('COM_JGIVE_N_ITEMS_UNPUBLISHED', $count, $singular_name);
					}
					elseif ($value == 2)
					{
						$ntext = Text::sprintf('COM_JGIVE_N_ITEMS_ARCHIVED', $count, $singular_name);
					}
					else
					{
						$ntext = Text::sprintf('COM_JGIVE_N_ITEMS_TRASHED', $count, $singular_name);
					}
				}

				$this->setMessage($ntext);
			}
			catch (Exception $e)
			{
				$this->setMessage($e->getMessage(), 'error');
			}
		}

		$this->setRedirect('index.php?option=com_jgive&view=' . $currentListView);
	}

	/**
	 * Removes an item.
	 *
	 * @return  void
	 *
	 * @since   1.7
	 */
	public function delete()
	{
		Session::checkToken() or  jexit(Text::_('JINVALID_TOKEN'));

		$cid = Factory::getApplication()->input->get('cid', array(), 'array');

		$controllerName = get_called_class();
		$controllerName = str_split($controllerName, strlen('JgiveController'));
		$currentController = $controllerName[1];
		$currentListView = strtolower($currentController);

		$singular_name = Text::_('COM_JGIVE_SINGULAR_' . strtoupper($currentController));
		$plural_name   = Text::_('COM_JGIVE_PLURAL_' . strtoupper($currentController));

		if (!is_array($cid) || count($cid) < 1)
		{
			Log::add(Text::sprintf('COM_JGIVE_NO_ITEMS_SELECTED', $plural_name), Log::WARNING, 'jerror');
		}
		else
		{
			$model = $this->getModel();

			ArrayHelper::toInteger($cid);

			try
			{
				$status = $model->delete($cid);
				$count = count($cid);

				if ($status)
				{
					if ($count > 1)
					{
						$ntext = Text::sprintf('COM_JGIVE_N_ITEMS_DELETED', $count, $plural_name);
					}
					else
					{
						$ntext = Text::sprintf('COM_JGIVE_N_ITEMS_DELETED', $count, $singular_name);
					}

					$this->setMessage($ntext);
				}
			}
			catch (Exception $e)
			{
				$this->setMessage($e->getMessage(), 'error');
			}
		}


		$this->setRedirect('index.php?option=com_jgive&view=' . $currentListView);
	}

	/**
	 * Method to feature records.
	 *
	 * @return void
	 *
	 * @since 1.7
	 */
	public function featured()
	{
		Session::checkToken() or jexit(Text::_('JINVALID_TOKEN'));

		$cid = Factory::getApplication()->input->get('cid', array(), 'array');
		$data = array(
			'featured' => 1,
			'unfeatured' => 0
		);

		$task = $this->getTask();
		$value = ArrayHelper::getValue($data, $task, 0, 'int');

		$controllerName = get_called_class();
		$controllerName = str_split($controllerName, strlen('JgiveController'));
		$currentController = $controllerName[1];
		$currentListView = strtolower($currentController);

		$singular_name = Text::_('COM_JGIVE_SINGULAR_' . strtoupper($currentController));
		$plural_name   = Text::_('COM_JGIVE_PLURAL_' . strtoupper($currentController));

		if (empty($cid))
		{
			Log::add(Text::sprintf('COM_JGIVE_N_ITEMS_SELECTED', $plural_name), Log::WARNING, 'jerror');
		}
		else
		{
			$model = $this->getModel();

			ArrayHelper::toInteger($cid);

			try
			{
				$model->featured($cid, $value);
				$count = count($cid);

				if ($count > 1)
				{
					if ($value === 1)
					{
						$ntext = Text::sprintf('COM_JGIVE_N_ITEMS_FEATURED', $count, $plural_name);
					}
					elseif ($value === 0)
					{
						$ntext = Text::sprintf('COM_JGIVE_N_ITEMS_UNFEATURED', $count, $plural_name);
					}
				}
				else
				{
					if ($value === 1)
					{
						$ntext = Text::sprintf('COM_JGIVE_N_ITEMS_FEATURED', $count, $singular_name);
					}
					elseif ($value === 0)
					{
						$ntext = Text::sprintf('COM_JGIVE_N_ITEMS_UNFEATURED', $count, $singular_name);
					}
				}

				$this->setMessage($ntext);
			}
			catch (Exception $e)
			{
				$this->setMessage($e->getMessage(), 'error');
			}
		}

		$this->setRedirect('index.php?option=com_jgive&view=' . $currentListView);
	}

	/**
	 * Method to save the submitted ordering values for records via AJAX.
	 *
	 * @return  void
	 *
	 * @since   1.7
	 */
	public function saveOrderAjax()
	{
		Session::checkToken() or jexit(Text::_('JINVALID_TOKEN'));

		$input = Factory::getApplication()->input;
		$pks = $input->post->get('cid', array(), 'array');
		$order = $input->post->get('order', array(), 'array');

		ArrayHelper::toInteger($pks);
		ArrayHelper::toInteger($order);

		$model = $this->getModel();

		$return = $model->saveorder($pks, $order);

		if ($return)
		{
			echo "1";
		}

		Factory::getApplication()->close();
	}
}

