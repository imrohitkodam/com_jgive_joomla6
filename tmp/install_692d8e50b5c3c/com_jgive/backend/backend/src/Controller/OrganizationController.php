<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Controller;

use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Session\Session;
use Joomla\CMS\MVC\Controller\FormController;

/**
 * Organization controller class.
 *
 * @package  JGive
 * @since    2.3.0
 */
class OrganizationController extends FormController
{
	/**
	 * Save campaign data
	 *
	 * @param   integer  $key     key.
	 *
	 * @param   integer  $urlVar  url
	 *
	 * @return  boolean|string  The arguments to append to the redirect URL.
	 *
	 * @since   2.3.0
	 */
	public function save($key = null, $urlVar = null)
	{
		Session::checkToken() or jexit(Text::_('JINVALID_TOKEN'));

		$app   = Factory::getApplication();
		$model = $this->getModel('Organization', 'JGiveModel');

		$data = $app->input->get('jform', array(), 'array');

		$allJformData = $data;

		$form = $model->getForm();

		$data = $model->validate($form, $data);

		$input = $app->input;

		if (!empty($data['other_city_value']) && $data['other_city_check'] == 1)
		{
			$data['city'] = 0;
		}

		if ($data['city'] != 0)
		{
			$data['other_city_value'] = '';
			$data['other_city_check'] = 0;
		}

		$errors = $model->getErrors();

		if (!empty($errors))
		{
			for ($i = 0, $n = count($errors); $i < $n && $i < 3; $i++)
			{
				if ($errors[$i] instanceof Exception)
				{
					$app->enqueueMessage($errors[$i]->getMessage(), 'warning');
				}
			}

			$app->setUserState('com_jgive.edit.organization.data', $allJformData);

			$app->setUserState('com_jgive.edit.organization.id', $allJformData['id']);

			$id = (int) $app->getUserState('com_jgive.edit.organization.id');
			$this->setRedirect(Route::_('index.php?option=com_jgive&view=organization&layout=edit&id=' . $id, false));

			return false;
		}

		$task   = $input->get('task');
		$tmpl   = $input->get('tmpl');
		$msg    = Text::_('COM_JGIVE_MSG_SUCCESS_SAVE_ORGANIZATION');
		$id     = $input->get('id');

		$organizationObjClass = JGive::organization();
		$return = $organizationObjClass->addOrganization($data);

		if ($return === false)
		{
			$organizationError = $organizationObjClass->getError();
			$app->setUserState('com_jgive.edit.organization.data', $allJformData);
			$this->setMessage($organizationError, 'warning');

			$id = (int) $app->getUserState('com_jgive.edit.organization.id');
			$this->setRedirect(Route::_('index.php?option=com_jgive&view=organization&layout=edit&id=' . $id, false));

			return false;
		}

		if (empty($id))
		{
			$id = $return;
		}

		switch ($task)
		{
			case 'apply':
			$redirect = Route::_('index.php?option=com_jgive&view=organization&layout=edit&id=' . $id, false);
			$app->enqueueMessage($msg, 'success');
			$app->redirect($redirect);
			break;

			case 'save2new':
			$redirect = Route::_('index.php?option=com_jgive&view=organization&layout=edit', false);
			$app->enqueueMessage($msg, 'success');
			$app->redirect($redirect);
			break;

			case 'save':
			if ($tmpl == 'component')
			{
				echo '<script type="text/javascript">
						jQuery(window.parent.document.getElementById("contact_name")).val("' . $data['name'] . '");
						jQuery(window.parent.document.getElementById("jform_contact_id")).val("org.' . $id . '");
						jQuery(window.parent.document.getElementById("contact_id")).val("org.' . $id . '");

						parent.jQuery("#newIndividualOrganization").modal("hide");
					</script>';
					break;
			}
			else
			{
				$redirect = Route::_('index.php?option=com_jgive&view=organizations', false);
				$app->enqueueMessage($msg, 'success');
				$app->redirect($redirect);
				break;
			}
		}
	}
}

