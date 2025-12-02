<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Site\Controller;

use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;


/**
 * Donor controller class.
 *
 * @since  1.6
 */
class DonorController extends JgiveController
{
	/**
	 * Method to check out an item for editing and redirect to the edit form.
	 *
	 * @return void
	 *
	 * @since    1.6
	 */
	public function edit()
	{
		$app = Factory::getApplication();

		$previousId = (int) $app->getUserState('com_jgive.edit.donor.id');
		$editId     = $app->input->getInt('id', 0);

		$app->setUserState('com_jgive.edit.donor.id', $editId);

		$model = $this->getModel('Donor', 'JgiveModel');

		if ($editId)
		{
			$model->checkout($editId);
		}

		if ($previousId && $previousId !== $editId)
		{
			$model->checkin($previousId);
		}

		$this->setRedirect(Route::_('index.php?option=com_jgive&view=donorform&layout=edit', false));
	}

	/**
	 * Method to save a user's profile data.
	 *
	 * @return    void
	 *
	 * @throws Exception
	 * @since    1.6
	 */
	public function publish()
	{
		$app = Factory::getApplication();

		$user = Factory::getUser();

		if ($user->authorise('core.edit', 'com_jgive') || $user->authorise('core.edit.state', 'com_jgive'))
		{
			$model = $this->getModel('Donor', 'JgiveModel');

			$id    = $app->input->getInt('id');
			$state = $app->input->getInt('state');

			$return = $model->publish($id, $state);

			if ($return === false)
			{
				$this->setMessage(Text::sprintf('Save failed: %s', $model->getError()), 'warning');
			}

			$app->setUserState('com_jgive.edit.donor.id', null);

			$app->setUserState('com_jgive.edit.donor.data', null);

			$this->setMessage(Text::_('COM_JGIVE_ITEM_SAVED_SUCCESSFULLY'));
			$menu = Factory::getApplication()->getMenu();
			$item = $menu->getActive();

			if (!$item)
			{
				$this->setRedirect(Route::_('index.php?option=com_jgive&view=donors', false));
			}
			else
			{
				$this->setRedirect(Route::_($item->link . $menuitemid, false));
			}
		}
		else
		{
			throw new Exception(500);
		}
	}

	/**
	 * Remove data
	 *
	 * @return void
	 *
	 * @throws Exception
	 */
	public function remove()
	{
		$app = Factory::getApplication();

		$user = Factory::getUser();

		if ($user->authorise('core.delete', 'com_jgive'))
		{
			$model = $this->getModel('Donor', 'JgiveModel');

			$id = $app->input->getInt('id', 0);

			$return = $model->delete($id);

			if ($return === false)
			{
				$this->setMessage(Text::sprintf('Delete failed', $model->getError()), 'warning');
			}
			else
			{
				if ($return)
				{
					$model->checkin($return);
				}

				$app->setUserState('com_jgive.edit.donor.id', null);

				$app->setUserState('com_jgive.edit.donor.data', null);

				$this->setMessage(Text::_('COM_JGIVE_ITEM_DELETED_SUCCESSFULLY'));
			}

			$menu = Factory::getApplication()->getMenu();
			$item = $menu->getActive();
			$this->setRedirect(Route::_($item->link, false));
		}
		else
		{
			throw new Exception(500);
		}
	}
}

