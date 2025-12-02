<?php

/**
 * @package     JGive
 * @subpackage  com_jgive
 *
 * @author      Techjoomla <extensions@techjoomla.com>
 * @copyright   Copyright (C) 2009 - 2025 Techjoomla. All rights reserved.
 * @license     http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 */

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;

$params = ComponentHelper::getParams('com_jgive');

// Icon constants.
define('JGIVE_ICON_CHECKMARK', " icon-checkmark");
define('JGIVE_ICON_MINUS', " icon-minus-2");
define('JGIVE_ICON_PLUS', " icon-plus-2");
define('JGIVE_ICON_EDIT', " icon-pencil-2");
define('JGIVE_ICON_REMOVE', " icon-cancel-2");
define('JGIVE_TOOLBAR_ICON_SETTINGS', "icon-cog");

// Determine Bootstrap version for compatibility
$bsVersion = $params->get('bootstrap_version', '', 'STRING');

if (empty($bsVersion))
{
	$bsVersion = 'bs5'; // Joomla 6 uses Bootstrap 5
}

define('JGIVE_LOAD_BOOTSTRAP_VERSION', $bsVersion);

// Include legacy initialization for backward compatibility
// TODO: Move to service providers
$tjInitFile = JPATH_SITE . '/components/com_jgive/includes/jgive.php';
if (file_exists($tjInitFile))
{
	include_once $tjInitFile;
}

// Get the component
$component = Factory::getApplication()->bootComponent('com_jgive');

// Get the dispatcher
$dispatcher = $component->getDispatcher(Factory::getApplication());

// Dispatch the request
$result = $dispatcher->dispatch();

// Render the result
echo $result ?? '';
