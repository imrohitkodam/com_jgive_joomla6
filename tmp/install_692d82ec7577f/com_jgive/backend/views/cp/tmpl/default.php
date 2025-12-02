<?php
/**
 * @package     JGive
 * @subpackage  com_jgive
 *
 * @author      Techjoomla <extensions@techjoomla.com>
 * @copyright   Copyright (C) 2009 - 2020 Techjoomla. All rights reserved.
 * @license     http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 */

defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;

jimport( 'joomla.html.html.tabs' );

HTMLHelper::_('stylesheet', 'components/com_jgive/assets/css/jgive.css');

/* joomla  3.0 */
$xml = simplexml_load_file(JPATH_SITE.'/administrator/components/com_jgive/jgive.xml');
$currentversion = (string)$xml->version;

if ($xml->document)
{
	foreach($xml->document->_children as $var)
	{
		if($var->_name=='version')
		{
			$currentversion = $var->_data;
		}
	}
}

$options = array(
    'startOffset' => 0,  // 0 starts on the first tab, 1 starts the second, etc...
    'useCookie' => true, // this must not be a string. Don't use quotes.
);
?>
		<?php
		// Joomla 6 - Always use sidebar layout
		if (!empty( $this->sidebar)) : ?>
			<div id="j-sidebar-container" class="span2">
				<?php echo $this->sidebar; ?>
			</div>
			<div id="j-main-container" class="span10">
		<?php else : ?>
			<div id="j-main-container">
		<?php endif; ?>
<div id="cpanel" class= "techjoomla-bootstrap" style="float: left; width: 100%;">
		<div id= "cp1" style="float: left; width: 60%;">
			<div style="float: left;">
				<div class="icon">
					<a href="index.php?option=com_jgive&view=campaigns&layout=default">
					<img src="<?php echo Uri::base()?>components/com_jgive/assets/images/icon-48-campaigns.png" alt="<?php echo Text::_("COM_JGIVE_CAMPAIGNS");?>"/>
					<span><?php echo Text::_("COM_JGIVE_CAMPAIGNS");?></span>
					</a>
				</div>
			</div>
			<div style="float: left;">
				<div class="icon">
					<a href="index.php?option=com_categories&view=categories&extension=com_jgive">
					<img src="<?php echo Uri::base()?>components/com_jgive/assets/images/icon-48-categories.png" alt="<?php echo Text::_("COM_JGIVE_REPORTS");?>"/>
					<span><?php echo Text::_("COM_JGIVE_CATEGORIES");?></span>
					</a>
				</div>
			</div>
			<div style="float: left;">
				<div class="icon">
					<a href="index.php?option=com_jgive&view=reports&layout=default">
					<img src="<?php echo Uri::base()?>components/com_jgive/assets/images/icon-48-reports.png" alt="<?php echo Text::_("COM_JGIVE_REPORTS");?>"/>
					<span><?php echo Text::_("COM_JGIVE_REPORTS");?></span>
					</a>
				</div>
			</div>
			<div style="float: left;">
				<div class="icon">
					<a href="index.php?option=com_jgive&view=reports&layout=payouts">
					<img src="<?php echo Uri::base()?>components/com_jgive/assets/images/icon-48-payouts.png" alt="<?php echo Text::_("COM_JGIVE_PAYOUT_REPORTS");?>"/>
					<span><?php echo Text::_("COM_JGIVE_PAYOUT_REPORTS");?></span>
					</a>
				</div>
			</div>
			<div style="float: left;">
				<div class="icon">
					<a href="index.php?option=com_jgive&view=donations">
					<img src="<?php echo Uri::base()?>components/com_jgive/assets/images/icon-48-donations.png" alt="<?php echo Text::_("COM_JGIVE_DONATIONS");?>"/>
					<span><?php echo Text::_("COM_JGIVE_DONATIONS");?></span>
					</a>
				</div>
			</div>
		</div>

		<div id="cp2" class="cp2" style="float: left; width: 40%;padding-bottom: 10px; ">

		<?php
			$versionHTML = '<span class="label label-info">' .
								Text::_('COM_JGIVE_HAVE_INSTALLED_VER') . ': ' . $this->version .
							'</span>';

			if ($this->latestVersion)
			{
				if ($this->latestVersion->version > $this->version)
				{
					$versionHTML = '<div class="alert alert-error">' .
										'<i class="icon-puzzle install"></i>' .
										Text::_('COM_JGIVE_HAVE_INSTALLED_VER') . ': ' . $this->version .
										'<br/>' .
										'<i class="icon icon-info"></i>' .
										Text::_("COM_JGIVE_NEW_VER_AVAIL") . ': ' . $this->latestVersion->version .
										'
										<br/>' .
										'<i class="icon icon-warning"></i>' .
										'<span class="small">' .
											Text::_("COM_JGIVE_LIVE_UPDATE_BACKUP_WARNING") . '
										</span>' . '
									</div>

									<div style="text-align:center">
										<a href="index.php?option=com_installer&view=update" class="btn btn-small btn-primary">' .
											Text::sprintf('COM_JGIVE_LIVE_UPDATE_TEXT', $this->latestVersion->version) . '
										</a>
									</div>';
				}
			}
			?>

			<div class="row">
				<?php if (!$this->downloadid): ?>
					<div class="">
						<div class="clearfix pull-right">
							<div class="alert alert-warning">
								<?php echo JText::sprintf('COM_JGIVE_LIVE_UPDATE_DOWNLOAD_ID_MSG', '<a href="https://techjoomla.com/about-tj/faqs/#how-to-get-your-download-id" target="_blank">' . JText::_('COM_JGIVE_LIVE_UPDATE_DOWNLOAD_ID_MSG2') . '</a>'); ?>
							</div>
						</div>
					</div>
				<?php endif; ?>

				<div class="">
					<div class="clearfix">
						<?php echo $versionHTML; ?>
					</div>
				</div>
			</div>


		</div>
</div>

<br/>
<div class="row-fluid2">
	<div class="span12">
		<div class="alert alert-info">
			<a class="btn"
			href="index.php?option=com_jgive&task=updateAllCampaignsSuccessStatus"
			target="_blank">
				<?php echo Text::_('COM_JGIVE_UPDATE_CAMP_SUCCESS_STATUS_TASK_1'); ?>
			</a>
			 <?php echo Text::_('COM_JGIVE_UPDATE_CAMP_SUCCESS_STATUS_TASK_2'); ?>
		</div>
	</div>
</div>
<br/>

<table style="margin-bottom: 5px; width: 100%; border-top: thin solid #e5e5e5; table-layout: fixed;">
	<tbody>
		<tr>
			<td style="text-align: left; width: 33%;">
				<a href="index.php?option=com_jgive&view=campaigns&layout=default">
				<a href="http://techjoomla.com/index.php?option=com_billets&view=tickets&layout=form&Itemid=18" target="_blank"><?php echo JText::_("COM_JGIVE_TECHJ_SUP"); ?></a>
				<br />
				<a href="http://twitter.com/techjoomla" target="_blank"><?php echo JText::_("COM_JGIVE_TJ_FOL_ON_TWIT"); ?></a>
				<br />
				<a href="http://www.facebook.com/techjoomla" target="_blank"><?php echo JText::_("COM_JGIVE_TJ_FOL_ON_FB"); ?></a>
				<br />
				<a href="http://extensions.joomla.org/extensions/extension-specific/jomsocial-extensions/17320" target="_blank"><?php echo JText::_( "COM_JGIVE_TJ_JED_FED" ); ?> </a>
			</td>
			<td style="text-align: center; width: 50%;"><?php echo Text::_("COM_JGIVE_TJ_PROD_INTRO" ); ?>
				<br />
				<?php echo Text::_("COM_JGIVE_TJ_COPYRIGHT"); ?>
				<br />
				<?php echo Text::_("COM_JGIVE_TJ_VERSION").' '.$currentversion; ?>
				<br />
			</td>
			<td style="text-align: right; width: 33%;">
				<a href='http://techjoomla.com/' taget='_blank'> <img src="<?php echo JUri::base() ?>components/com_jgive/assets/images/techjoomla.png" alt="TechJoomla" style="vertical-align:text-top;"/></a>
			</td>
		</tr>
	</tbody>
</table>

<?php else: ?>
<div id="JGive_cpanel" class="row-fluid" >
	<div class= "cpanel-left span9 hidden-phone" >
		<div class="cpanel row-fluid">
			<div class="icon-wrapper span2">
				<div class="icon">
					<a class="thumbnail btn" href="index.php?option=com_jgive&view=campaigns&layout=default">
					<img src="<?php echo Uri::base()?>components/com_jgive/assets/images/icon-48-campaigns.png" alt="<?php echo Text::_("COM_JGIVE_CAMPAIGNS");?>"/>
					<span><?php echo Text::_("COM_JGIVE_CAMPAIGNS");?></span>
					</a>
				</div>
			</div>
			<div class="icon-wrapper span2">
				<div class="icon">
				<a class="thumbnail btn" href="index.php?option=com_categories&view=categories&extension=com_jgive">
				<img src="<?php echo Uri::base()?>components/com_jgive/assets/images/icon-48-categories.png" alt="<?php echo Text::_("COM_JGIVE_REPORTS");?>"/>
				<span><?php echo Text::_("COM_JGIVE_CATEGORIES");?></span>
				</a>
				</div>
			</div>
			<div class="icon-wrapper span2">
				<div class="icon">
				<a class="thumbnail btn" href="index.php?option=com_jgive&view=reports&layout=default">
				<img src="<?php echo Uri::base()?>components/com_jgive/assets/images/icon-48-reports.png" alt="<?php echo Text::_("COM_JGIVE_REPORTS");?>"/>
				<span><?php echo Text::_("COM_JGIVE_REPORTS");?></span>
				</a>
				</div>
			</div>
			<div class="icon-wrapper span2">
				<div class="icon">
				<a class="thumbnail btn" href="index.php?option=com_jgive&view=reports&layout=payouts">
				<img src="<?php echo Uri::base()?>components/com_jgive/assets/images/icon-48-payouts.png" alt="<?php echo Text::_("COM_JGIVE_PAYOUT_REPORTS");?>"/>
				<span><?php echo Text::_("COM_JGIVE_PAYOUT_REPORTS");?></span>
				</a>
				</div>
			</div>
			<div class="icon-wrapper span2">
				<div class="icon">
				<a class="thumbnail btn" href="index.php?option=com_jgive&view=donations">
				<img src="<?php echo Uri::base()?>components/com_jgive/assets/images/icon-48-donations.png" alt="<?php echo Text::_("COM_JGIVE_DONATIONS");?>"/>
				<span><?php echo Text::_("COM_JGIVE_DONATIONS");?></span>
				</a>
				</div>
			</div>
		</div>
	</div>
	<div class="cpanel-right span3 width-40" >

		<?php
			echo HTMLHelper::_('tabs.start', 'tab_group_id', $options);
			echo HTMLHelper::_('tabs.panel', '', 'panel1');

			$versionHTML = '<span class="label label-info">' .
								Text::_('COM_JGIVE_HAVE_INSTALLED_VER') . ': ' . $this->version .
							'</span>';

			if ($this->latestVersion)
			{
				if ($this->latestVersion->version > $this->version)
				{
					$versionHTML = '<div class="alert alert-error">' .
										'<i class="icon-puzzle install"></i>' .
										Text::_('COM_JGIVE_HAVE_INSTALLED_VER') . ': ' . $this->version .
										'<br/>' .
										'<i class="icon icon-info"></i>' .
										Text::_("COM_JGIVE_NEW_VER_AVAIL") . ': ' .
										'<span class="jlike_latest_version_number">' .
											$this->latestVersion->version .
										'</span>
										<br/>' .
										'<i class="icon icon-warning"></i>' .
										'<span class="small">' .
											Text::_("COM_JGIVE_LIVE_UPDATE_BACKUP_WARNING") . '
										</span>' . '
									</div>

									<div style="text-align:center">
										<a href="index.php?option=com_installer&view=update" class="btn btn-small btn-primary">' .
											Text::sprintf('COM_JGIVE_LIVE_UPDATE_TEXT', $this->latestVersion->version) . '
										</a>
									</div>';
				}
			}
			?>

			<div class="row-fluid">
				<?php if (!$this->downloadid): ?>
					<div class="">
						<div class="clearfix pull-right">
							<div class="alert alert-warning">
								<?php echo JText::sprintf('COM_JGIVE_LIVE_UPDATE_DOWNLOAD_ID_MSG', '<a href="https://techjoomla.com/about-tj/faqs/#how-to-get-your-download-id" target="_blank">' . JText::_('COM_JGIVE_LIVE_UPDATE_DOWNLOAD_ID_MSG2') . '</a>'); ?>
							</div>
						</div>
					</div>
				<?php endif; ?>

				<div class="">
					<div class="clearfix">
						<?php echo $versionHTML; ?>
					</div>
				</div>
			</div>

		<?php
			echo HTMLHelper::_('tabs.end');
		?>
		</div>

</div>
<br/><br/><br/><br/>
<div class="clearfix">&nbsp;</div>

<hr/>
<div class="row-fluid">
<a class="btn"
href="index.php?option=com_jgive&task=updateAllCampaignsSuccessStatus"
target="_blank">
	<?php echo Text::_('COM_JGIVE_UPDATE_CAMP_SUCCESS_STATUS_TASK_1'); ?>
</a>
 <?php echo Text::_('COM_JGIVE_UPDATE_CAMP_SUCCESS_STATUS_TASK_2'); ?>
</div>
<div class="clearfix">&nbsp;</div>

<table style="margin-bottom: 5px; width: 100%; border-top: thin solid #e5e5e5; table-layout: fixed;">
	<tbody>
		<tr>
			<td style="text-align: left; width: 33%;">
				<a href="http://techjoomla.com/index.php?option=com_billets&view=tickets&layout=form&Itemid=18" target="_blank"><?php echo JText::_("COM_JGIVE_TECHJ_SUP"); ?></a>
				<br />
				<a href="http://twitter.com/techjoomla" target="_blank"><?php echo JText::_("COM_JGIVE_TJ_FOL_ON_TWIT"); ?></a>
				<br />
				<a href="http://www.facebook.com/techjoomla" target="_blank"><?php echo JText::_("COM_JGIVE_TJ_FOL_ON_FB"); ?></a>
				<br />
				<a href="http://extensions.joomla.org/extensions/communication/instant-messaging/9344" target="_blank"><?php echo JText::_( "COM_JGIVE_TJ_JED_FED" ); ?> </a>
			</td>
			<td style="text-align: center; width: 33%;">
				<h2><?php echo Text::_('COM_JGIVE_ABOUT1'); ?></h2>
			</td>
			<td style="text-align: right; width: 33%;">
				<a href='http://techjoomla.com/' taget='_blank'> <img src="<?php echo JUri::base() ?>components/com_jgive/assets/images/techjoomla.png" alt="TechJoomla" style="vertical-align:text-top;"/></a>
				<br />
				<?php echo Text::_("COM_JGIVE_TJ_COPYRIGHT"); ?>
				<br />
			</td>
		</tr>
	</tbody>
</table>


<?php endif;?>

