<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Site\Helper;

use Joomla\CMS\Categories\Categories;

/**
 * Jgive Categories helper.
 *
 * @since  1.0.0
 */
class JGiveCategoriesHelper extends Categories
{
	/**
	 * Method acts as a consturctor
	 *
	 * @param   ARRAY  $options  categories with parent
	 *
	 * @since   1.0.0
	 */
	public function __construct($options = array())
	{
		$options['table'] = '#__categories';
		$options['extension'] = 'com_jgive';
		parent::__construct($options);
	}
}

