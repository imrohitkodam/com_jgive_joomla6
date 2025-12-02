<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Controller;

use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;

/**
 * Individual controller class.
 *
 * @package  JGive
 * @since    2.3.0
 */
class IndividualController extends FormController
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
		Session::checkToken('post') or jexit(Text::_('JINVALID_TOKEN'));

		$app   = Factory::getApplication();
		$model = $this->getModel('Individual', 'JGiveModel');
		$data  = $app->input->get('jform', array(), 'array');
		$tmpl  = $app->input->get('tmpl');

		$all_jform_data = $data;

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
				else
				{
					$app->enqueueMessage($errors[$i], 'error');
				}
			}

			$app->setUserState('com_jgive.edit.individual.data', $all_jform_data);

			$app->setUserState('com_jgive.edit.individual.id', $all_jform_data['id']);

			$id = (int) $app->getUserState('com_jgive.edit.individual.id');

			if ($tmpl == 'component')
			{
				$this->setRedirect(Route::_('index.php?option=com_jgive&view=individual&layout=edit&tmpl=component', false));
			}
			else
			{
				$this->setRedirect(Route::_('index.php?option=com_jgive&view=individual&layout=edit&id=' . $id, false));
			}

			return false;
		}

		$task          = $input->get('task');
		$msg           = Text::_('COM_JGIVE_MSG_SUCCESS_SAVE_INDIVIDUAL');

		$return = JGive::individual()->addIndividualDonor($data);

		if ($return === false)
		{
			$app->setUserState('com_jgive.edit.individual.data', $all_jform_data);

			$id = (int) $app->getUserState('com_jgive.edit.individual.id');
			$this->setRedirect(Route::_('index.php?option=com_jgive&view=individual&layout=edit&id=' . $id, false));

			return false;
		}

		switch ($task)
		{
			case 'apply':
			$redirect = Route::_('index.php?option=com_jgive&view=individual&layout=edit&id=' . $return, false);
			$app->enqueueMessage($msg, 'success');
			$app->redirect($redirect);
			break;

			case 'save2new':
			$redirect = Route::_('index.php?option=com_jgive&view=individual&layout=edit', false);
			$app->enqueueMessage($msg, 'success');
			$app->redirect($redirect);
			break;

			case 'save':

			if ($tmpl == 'component')
			{
				echo '<script type="text/javascript">

						jQuery(window.parent.document.getElementById("contact_name")).val("' . $data['first_name'] . '");
						jQuery(window.parent.document.getElementById("jform_contact_name")).val("' . $data['first_name'] . '");
						jQuery(window.parent.document.getElementById("jform_contact_id")).val("ind.' . $return . '");
						jQuery(window.parent.document.getElementById("contact_id")).val("ind.' . $return . '");

						parent.jQuery("#newIndividualDonor").modal("hide");
					</script>';
				break;
			}
			else
			{
				$redirect = Route::_('index.php?option=com_jgive&view=individuals', false);
				$app->enqueueMessage($msg, 'success');
				$app->redirect($redirect);
				break;
			}
		}
	}
}

