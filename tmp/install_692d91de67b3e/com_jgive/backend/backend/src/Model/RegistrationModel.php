<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Model;

/**
 * JgiveModeluserRegistration model class.
 *
 * @package  JGive
 * @since    2.3.0
 */
class userRegistrationModel extends JgiveModelregistration
{
	/**
	 * Method to Stor Client Data.
	 *
	 * @param   Array  $data  Data
	 *
	 * @return  int|boolean
	 *
	 * @since    2.3.0
	 */
	public function store($data)
	{
		$JgiveModelregistration = new JgiveModelregistration;

		$randpass = $JgiveModelregistration->rand_str(6);
		$userid = $JgiveModelregistration->createnewuser($data, $randpass);

		if ($userid)
		{
			$JgiveModelregistration->SendMailNewUser($data, $randpass);
		}

		return $userid;
	}
}

