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

use Joomla\CMS\Factory;
use Joomla\CMS\Filesystem\File;
use Joomla\CMS\HTML\HTMLHelper;

// Load assets via Web Asset Manager
$wa = Factory::getApplication()->getDocument()->getWebAssetManager();

// Include legacy assets loading (temporary for backward compatibility)
$version = '4.1.0'; // TODO: Make dynamic from manifest
$options = ["version" => $version];

// Load media via HTMLHelper (compatibility layer for now)
$tjStrapperPath = JPATH_SITE . '/media/techjoomla_strapper/tjstrapper.php';

if (File::exists($tjStrapperPath))
{
	require_once $tjStrapperPath;
	TjStrapper::loadTjAssets('com_jgive');
}

// Frontend css
HTMLHelper::_('stylesheet', 'media/com_jgive/css/jgive.css', $options);
HTMLHelper::_('stylesheet', 'media/com_jgive/css/artificiers.min.css', $options);

// Backend css
HTMLHelper::_('stylesheet', 'media/com_jgive/css/jgive_admin.css', $options);
HTMLHelper::_('script', 'media/com_jgive/javascript/jgive.js');

// Select Tags input
HTMLHelper::_('stylesheet', 'media/com_jgive/css/bootstrap-tagsinput.css');
HTMLHelper::_('script', 'media/com_jgive/javascript/bootstrap-tagsinput.min.js');

// Include legacy initialization for backward compatibility
// TODO: Move to service providers
$tjInitFile = JPATH_SITE . '/components/com_jgive/includes/jgive.php';
if (File::exists($tjInitFile))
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
