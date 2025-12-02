#
#<?php die('Forbidden.'); ?>
#Date: 2025-12-01 12:09:53 UTC
#Software: Joomla! 6.0.0 Stable [ Kuimarisha ] 14-October-2025 16:00 UTC

#Fields: datetime	priority clientip	category	message
2025-12-01T12:09:53+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type ParseError thrown with message "syntax error, unexpected token "else"". Stack trace: #0 [ROOT]/libraries/src/Router/SiteRouter.php(575): Joomla\CMS\Extension\LegacyComponent->createRouter()
#1 [ROOT]/libraries/src/Router/SiteRouter.php(406): Joomla\CMS\Router\SiteRouter->getComponentRouter()
#2 [ROOT]/libraries/src/Router/Router.php(446): Joomla\CMS\Router\SiteRouter->buildComponentPreprocess()
#3 [ROOT]/libraries/src/Router/Router.php(202): Joomla\CMS\Router\Router->processBuildRules()
#4 [ROOT]/libraries/src/Router/Route.php(150): Joomla\CMS\Router\Router->build()
#5 [ROOT]/libraries/src/Router/Route.php(99): Joomla\CMS\Router\Route::link()
#6 [ROOT]/modules/mod_menu/src/Helper/MenuHelper.php(156): Joomla\CMS\Router\Route::_()
#7 [ROOT]/modules/mod_menu/src/Dispatcher/Dispatcher.php(61): Joomla\Module\Menu\Site\Helper\MenuHelper->getItems()
#8 [ROOT]/modules/mod_menu/src/Dispatcher/Dispatcher.php(39): Joomla\Module\Menu\Site\Dispatcher\Dispatcher->getLayoutData()
#9 [ROOT]/libraries/src/Helper/ModuleHelper.php(289): Joomla\Module\Menu\Site\Dispatcher\Dispatcher->dispatch()
#10 [ROOT]/libraries/src/Helper/ModuleHelper.php(160): Joomla\CMS\Helper\ModuleHelper::renderRawModule()
#11 [ROOT]/libraries/src/Document/Renderer/Html/ModuleRenderer.php(99): Joomla\CMS\Helper\ModuleHelper::renderModule()
#12 [ROOT]/libraries/src/Document/HtmlDocument.php(681): Joomla\CMS\Document\Renderer\Html\ModuleRenderer->render()
#13 [ROOT]/templates/cassiopeia/index.php(112): Joomla\CMS\Document\HtmlDocument->countModules()
#14 [ROOT]/libraries/src/Document/HtmlDocument.php(731): require('...')
#15 [ROOT]/libraries/src/Document/HtmlDocument.php(785): Joomla\CMS\Document\HtmlDocument->_loadTemplate()
#16 [ROOT]/libraries/src/Document/HtmlDocument.php(622): Joomla\CMS\Document\HtmlDocument->_fetchTemplate()
#17 [ROOT]/libraries/src/Application/CMSApplication.php(1116): Joomla\CMS\Document\HtmlDocument->parse()
#18 [ROOT]/libraries/src/Application/SiteApplication.php(739): Joomla\CMS\Application\CMSApplication->render()
#19 [ROOT]/libraries/src/Application/CMSApplication.php(325): Joomla\CMS\Application\SiteApplication->render()
#20 [ROOT]/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#21 [ROOT]/index.php(51): require_once('...')
#22 {main}
2025-12-01T12:09:53+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type ParseError thrown with message "syntax error, unexpected token "else"". Stack trace: #0 [ROOT]/libraries/src/Router/SiteRouter.php(575): Joomla\CMS\Extension\LegacyComponent->createRouter()
#1 [ROOT]/libraries/src/Router/SiteRouter.php(406): Joomla\CMS\Router\SiteRouter->getComponentRouter()
#2 [ROOT]/libraries/src/Router/Router.php(446): Joomla\CMS\Router\SiteRouter->buildComponentPreprocess()
#3 [ROOT]/libraries/src/Router/Router.php(202): Joomla\CMS\Router\Router->processBuildRules()
#4 [ROOT]/libraries/src/Router/Route.php(150): Joomla\CMS\Router\Router->build()
#5 [ROOT]/libraries/src/Router/Route.php(99): Joomla\CMS\Router\Route::link()
#6 [ROOT]/modules/mod_menu/src/Helper/MenuHelper.php(156): Joomla\CMS\Router\Route::_()
#7 [ROOT]/modules/mod_menu/src/Dispatcher/Dispatcher.php(61): Joomla\Module\Menu\Site\Helper\MenuHelper->getItems()
#8 [ROOT]/modules/mod_menu/src/Dispatcher/Dispatcher.php(39): Joomla\Module\Menu\Site\Dispatcher\Dispatcher->getLayoutData()
#9 [ROOT]/libraries/src/Helper/ModuleHelper.php(289): Joomla\Module\Menu\Site\Dispatcher\Dispatcher->dispatch()
#10 [ROOT]/libraries/src/Helper/ModuleHelper.php(160): Joomla\CMS\Helper\ModuleHelper::renderRawModule()
#11 [ROOT]/libraries/src/Document/Renderer/Html/ModuleRenderer.php(99): Joomla\CMS\Helper\ModuleHelper::renderModule()
#12 [ROOT]/libraries/src/Document/HtmlDocument.php(681): Joomla\CMS\Document\Renderer\Html\ModuleRenderer->render()
#13 [ROOT]/templates/cassiopeia/index.php(112): Joomla\CMS\Document\HtmlDocument->countModules()
#14 [ROOT]/libraries/src/Document/HtmlDocument.php(731): require('...')
#15 [ROOT]/libraries/src/Document/HtmlDocument.php(785): Joomla\CMS\Document\HtmlDocument->_loadTemplate()
#16 [ROOT]/libraries/src/Document/HtmlDocument.php(622): Joomla\CMS\Document\HtmlDocument->_fetchTemplate()
#17 [ROOT]/libraries/src/Application/CMSApplication.php(1116): Joomla\CMS\Document\HtmlDocument->parse()
#18 [ROOT]/libraries/src/Application/SiteApplication.php(739): Joomla\CMS\Application\CMSApplication->render()
#19 [ROOT]/libraries/src/Application/CMSApplication.php(325): Joomla\CMS\Application\SiteApplication->render()
#20 [ROOT]/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#21 [ROOT]/index.php(51): require_once('...')
#22 {main}
2025-12-01T12:13:05+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type ParseError thrown with message "syntax error, unexpected token "else"". Stack trace: #0 [ROOT]/libraries/src/Router/SiteRouter.php(575): Joomla\CMS\Extension\LegacyComponent->createRouter()
#1 [ROOT]/libraries/src/Router/SiteRouter.php(406): Joomla\CMS\Router\SiteRouter->getComponentRouter()
#2 [ROOT]/libraries/src/Router/Router.php(446): Joomla\CMS\Router\SiteRouter->buildComponentPreprocess()
#3 [ROOT]/libraries/src/Router/Router.php(202): Joomla\CMS\Router\Router->processBuildRules()
#4 [ROOT]/libraries/src/Router/Route.php(150): Joomla\CMS\Router\Router->build()
#5 [ROOT]/libraries/src/Router/Route.php(99): Joomla\CMS\Router\Route::link()
#6 [ROOT]/modules/mod_menu/src/Helper/MenuHelper.php(156): Joomla\CMS\Router\Route::_()
#7 [ROOT]/modules/mod_menu/src/Dispatcher/Dispatcher.php(61): Joomla\Module\Menu\Site\Helper\MenuHelper->getItems()
#8 [ROOT]/modules/mod_menu/src/Dispatcher/Dispatcher.php(39): Joomla\Module\Menu\Site\Dispatcher\Dispatcher->getLayoutData()
#9 [ROOT]/libraries/src/Helper/ModuleHelper.php(289): Joomla\Module\Menu\Site\Dispatcher\Dispatcher->dispatch()
#10 [ROOT]/libraries/src/Helper/ModuleHelper.php(160): Joomla\CMS\Helper\ModuleHelper::renderRawModule()
#11 [ROOT]/libraries/src/Document/Renderer/Html/ModuleRenderer.php(99): Joomla\CMS\Helper\ModuleHelper::renderModule()
#12 [ROOT]/libraries/src/Document/HtmlDocument.php(681): Joomla\CMS\Document\Renderer\Html\ModuleRenderer->render()
#13 [ROOT]/templates/cassiopeia/index.php(112): Joomla\CMS\Document\HtmlDocument->countModules()
#14 [ROOT]/libraries/src/Document/HtmlDocument.php(731): require('...')
#15 [ROOT]/libraries/src/Document/HtmlDocument.php(785): Joomla\CMS\Document\HtmlDocument->_loadTemplate()
#16 [ROOT]/libraries/src/Document/HtmlDocument.php(622): Joomla\CMS\Document\HtmlDocument->_fetchTemplate()
#17 [ROOT]/libraries/src/Application/CMSApplication.php(1116): Joomla\CMS\Document\HtmlDocument->parse()
#18 [ROOT]/libraries/src/Application/SiteApplication.php(739): Joomla\CMS\Application\CMSApplication->render()
#19 [ROOT]/libraries/src/Application/CMSApplication.php(325): Joomla\CMS\Application\SiteApplication->render()
#20 [ROOT]/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#21 [ROOT]/index.php(51): require_once('...')
#22 {main}
2025-12-01T12:13:06+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type ParseError thrown with message "syntax error, unexpected token "else"". Stack trace: #0 [ROOT]/libraries/src/Router/SiteRouter.php(575): Joomla\CMS\Extension\LegacyComponent->createRouter()
#1 [ROOT]/libraries/src/Router/SiteRouter.php(406): Joomla\CMS\Router\SiteRouter->getComponentRouter()
#2 [ROOT]/libraries/src/Router/Router.php(446): Joomla\CMS\Router\SiteRouter->buildComponentPreprocess()
#3 [ROOT]/libraries/src/Router/Router.php(202): Joomla\CMS\Router\Router->processBuildRules()
#4 [ROOT]/libraries/src/Router/Route.php(150): Joomla\CMS\Router\Router->build()
#5 [ROOT]/libraries/src/Router/Route.php(99): Joomla\CMS\Router\Route::link()
#6 [ROOT]/modules/mod_menu/src/Helper/MenuHelper.php(156): Joomla\CMS\Router\Route::_()
#7 [ROOT]/modules/mod_menu/src/Dispatcher/Dispatcher.php(61): Joomla\Module\Menu\Site\Helper\MenuHelper->getItems()
#8 [ROOT]/modules/mod_menu/src/Dispatcher/Dispatcher.php(39): Joomla\Module\Menu\Site\Dispatcher\Dispatcher->getLayoutData()
#9 [ROOT]/libraries/src/Helper/ModuleHelper.php(289): Joomla\Module\Menu\Site\Dispatcher\Dispatcher->dispatch()
#10 [ROOT]/libraries/src/Helper/ModuleHelper.php(160): Joomla\CMS\Helper\ModuleHelper::renderRawModule()
#11 [ROOT]/libraries/src/Document/Renderer/Html/ModuleRenderer.php(99): Joomla\CMS\Helper\ModuleHelper::renderModule()
#12 [ROOT]/libraries/src/Document/HtmlDocument.php(681): Joomla\CMS\Document\Renderer\Html\ModuleRenderer->render()
#13 [ROOT]/templates/cassiopeia/index.php(112): Joomla\CMS\Document\HtmlDocument->countModules()
#14 [ROOT]/libraries/src/Document/HtmlDocument.php(731): require('...')
#15 [ROOT]/libraries/src/Document/HtmlDocument.php(785): Joomla\CMS\Document\HtmlDocument->_loadTemplate()
#16 [ROOT]/libraries/src/Document/HtmlDocument.php(622): Joomla\CMS\Document\HtmlDocument->_fetchTemplate()
#17 [ROOT]/libraries/src/Application/CMSApplication.php(1116): Joomla\CMS\Document\HtmlDocument->parse()
#18 [ROOT]/libraries/src/Application/SiteApplication.php(739): Joomla\CMS\Application\CMSApplication->render()
#19 [ROOT]/libraries/src/Application/CMSApplication.php(325): Joomla\CMS\Application\SiteApplication->render()
#20 [ROOT]/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#21 [ROOT]/index.php(51): require_once('...')
#22 {main}
2025-12-01T12:13:13+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Call to a member function setQuery() on null". Stack trace: #0 [ROOT]/tmp/install_692d8659a1e43/com_jgive/script.jgive.php(437): com_jgiveInstallerScript->fix_db_on_update()
#1 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(159): com_jgiveInstallerScript->update()
#2 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(188): Joomla\CMS\Installer\LegacyInstallerScript->__call()
#3 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(70): Joomla\CMS\Installer\LegacyInstallerScript->callOnScript()
#4 [ROOT]/libraries/src/Installer/InstallerAdapter.php(1084): Joomla\CMS\Installer\LegacyInstallerScript->update()
#5 [ROOT]/libraries/src/Installer/InstallerAdapter.php(777): Joomla\CMS\Installer\InstallerAdapter->triggerManifestScript()
#6 [ROOT]/libraries/src/Installer/Installer.php(688): Joomla\CMS\Installer\InstallerAdapter->install()
#7 [ROOT]/administrator/components/com_installer/src/Model/InstallModel.php(215): Joomla\CMS\Installer\Installer->install()
#8 [ROOT]/administrator/components/com_installer/src/Controller/InstallController.php(52): Joomla\Component\Installer\Administrator\Model\InstallModel->install()
#9 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): Joomla\Component\Installer\Administrator\Controller\InstallController->install()
#10 [ROOT]/libraries/src/Dispatcher/ComponentDispatcher.php(143): Joomla\CMS\MVC\Controller\BaseController->execute()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\ComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-01T12:18:47+00:00	WARNING 127.0.0.1	jerror	Joomla\Filesystem\File::delete: Failed deleting js
2025-12-01T12:26:04+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type ParseError thrown with message "syntax error, unexpected token "\", expecting ";"". Stack trace: #0 [ROOT]/tmp/install_692d895c0dffd/com_jgive/script.jgive.php(202): com_jgiveInstallerScript->_insertTjNotificationTemplates()
#1 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(159): com_jgiveInstallerScript->postflight()
#2 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(188): Joomla\CMS\Installer\LegacyInstallerScript->__call()
#3 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(114): Joomla\CMS\Installer\LegacyInstallerScript->callOnScript()
#4 [ROOT]/libraries/src/Installer/InstallerAdapter.php(1064): Joomla\CMS\Installer\LegacyInstallerScript->postflight()
#5 [ROOT]/libraries/src/Installer/InstallerAdapter.php(802): Joomla\CMS\Installer\InstallerAdapter->triggerManifestScript()
#6 [ROOT]/libraries/src/Installer/Installer.php(688): Joomla\CMS\Installer\InstallerAdapter->install()
#7 [ROOT]/administrator/components/com_installer/src/Model/InstallModel.php(215): Joomla\CMS\Installer\Installer->install()
#8 [ROOT]/administrator/components/com_installer/src/Controller/InstallController.php(52): Joomla\Component\Installer\Administrator\Model\InstallModel->install()
#9 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): Joomla\Component\Installer\Administrator\Controller\InstallController->install()
#10 [ROOT]/libraries/src/Dispatcher/ComponentDispatcher.php(143): Joomla\CMS\MVC\Controller\BaseController->execute()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\ComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-01T12:29:48+00:00	INFO 127.0.0.1	updater	Loading information from update site #2 with name "Accredited Joomla! Translations" and URL https://update.joomla.org/language/translationlist_6.xml took 0.84 seconds
2025-12-01T12:29:48+00:00	INFO 127.0.0.1	updater	Loading information from update site #3 with name "Joomla! Update Component" and URL https://update.joomla.org/core/extensions/com_joomlaupdate.xml took 0.29 seconds
2025-12-01T12:29:53+00:00	WARNING 127.0.0.1	jerror	Joomla\Filesystem\File::delete: Failed deleting js
2025-12-01T12:30:02+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Call to a member function getPath() on null". Stack trace: #0 [ROOT]/tmp/install_692d8a4a856ab/com_jgive/script.jgive.php(202): com_jgiveInstallerScript->_insertTjNotificationTemplates()
#1 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(159): com_jgiveInstallerScript->postflight()
#2 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(188): Joomla\CMS\Installer\LegacyInstallerScript->__call()
#3 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(114): Joomla\CMS\Installer\LegacyInstallerScript->callOnScript()
#4 [ROOT]/libraries/src/Installer/InstallerAdapter.php(1064): Joomla\CMS\Installer\LegacyInstallerScript->postflight()
#5 [ROOT]/libraries/src/Installer/InstallerAdapter.php(802): Joomla\CMS\Installer\InstallerAdapter->triggerManifestScript()
#6 [ROOT]/libraries/src/Installer/Installer.php(688): Joomla\CMS\Installer\InstallerAdapter->install()
#7 [ROOT]/administrator/components/com_installer/src/Model/InstallModel.php(215): Joomla\CMS\Installer\Installer->install()
#8 [ROOT]/administrator/components/com_installer/src/Controller/InstallController.php(52): Joomla\Component\Installer\Administrator\Model\InstallModel->install()
#9 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): Joomla\Component\Installer\Administrator\Controller\InstallController->install()
#10 [ROOT]/libraries/src/Dispatcher/ComponentDispatcher.php(143): Joomla\CMS\MVC\Controller\BaseController->execute()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\ComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-01T12:34:11+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type ParseError thrown with message "syntax error, unexpected token "\", expecting ";"". Stack trace: #0 [ROOT]/tmp/install_692d8b42d66ee/com_jgive/script.jgive.php(202): com_jgiveInstallerScript->_insertTjNotificationTemplates()
#1 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(159): com_jgiveInstallerScript->postflight()
#2 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(188): Joomla\CMS\Installer\LegacyInstallerScript->__call()
#3 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(114): Joomla\CMS\Installer\LegacyInstallerScript->callOnScript()
#4 [ROOT]/libraries/src/Installer/InstallerAdapter.php(1064): Joomla\CMS\Installer\LegacyInstallerScript->postflight()
#5 [ROOT]/libraries/src/Installer/InstallerAdapter.php(802): Joomla\CMS\Installer\InstallerAdapter->triggerManifestScript()
#6 [ROOT]/libraries/src/Installer/Installer.php(688): Joomla\CMS\Installer\InstallerAdapter->install()
#7 [ROOT]/administrator/components/com_installer/src/Model/InstallModel.php(215): Joomla\CMS\Installer\Installer->install()
#8 [ROOT]/administrator/components/com_installer/src/Controller/InstallController.php(52): Joomla\Component\Installer\Administrator\Model\InstallModel->install()
#9 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): Joomla\Component\Installer\Administrator\Controller\InstallController->install()
#10 [ROOT]/libraries/src/Dispatcher/ComponentDispatcher.php(143): Joomla\CMS\MVC\Controller\BaseController->execute()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\ComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-01T12:37:11+00:00	WARNING 127.0.0.1	jerror	Joomla\Filesystem\File::delete: Failed deleting js
2025-12-01T12:37:19+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type ParseError thrown with message "syntax error, unexpected token "\", expecting ";"". Stack trace: #0 [ROOT]/tmp/install_692d8bff95a08/com_jgive/script.jgive.php(202): com_jgiveInstallerScript->_insertTjNotificationTemplates()
#1 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(159): com_jgiveInstallerScript->postflight()
#2 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(188): Joomla\CMS\Installer\LegacyInstallerScript->__call()
#3 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(114): Joomla\CMS\Installer\LegacyInstallerScript->callOnScript()
#4 [ROOT]/libraries/src/Installer/InstallerAdapter.php(1064): Joomla\CMS\Installer\LegacyInstallerScript->postflight()
#5 [ROOT]/libraries/src/Installer/InstallerAdapter.php(802): Joomla\CMS\Installer\InstallerAdapter->triggerManifestScript()
#6 [ROOT]/libraries/src/Installer/Installer.php(688): Joomla\CMS\Installer\InstallerAdapter->install()
#7 [ROOT]/administrator/components/com_installer/src/Model/InstallModel.php(215): Joomla\CMS\Installer\Installer->install()
#8 [ROOT]/administrator/components/com_installer/src/Controller/InstallController.php(52): Joomla\Component\Installer\Administrator\Model\InstallModel->install()
#9 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): Joomla\Component\Installer\Administrator\Controller\InstallController->install()
#10 [ROOT]/libraries/src/Dispatcher/ComponentDispatcher.php(143): Joomla\CMS\MVC\Controller\BaseController->execute()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\ComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-01T12:38:28+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type ParseError thrown with message "syntax error, unexpected token "\", expecting ";"". Stack trace: #0 [ROOT]/tmp/install_692d8c4398048/com_jgive/script.jgive.php(202): com_jgiveInstallerScript->_insertTjNotificationTemplates()
#1 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(159): com_jgiveInstallerScript->postflight()
#2 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(188): Joomla\CMS\Installer\LegacyInstallerScript->__call()
#3 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(114): Joomla\CMS\Installer\LegacyInstallerScript->callOnScript()
#4 [ROOT]/libraries/src/Installer/InstallerAdapter.php(1064): Joomla\CMS\Installer\LegacyInstallerScript->postflight()
#5 [ROOT]/libraries/src/Installer/InstallerAdapter.php(802): Joomla\CMS\Installer\InstallerAdapter->triggerManifestScript()
#6 [ROOT]/libraries/src/Installer/Installer.php(688): Joomla\CMS\Installer\InstallerAdapter->install()
#7 [ROOT]/administrator/components/com_installer/src/Model/InstallModel.php(215): Joomla\CMS\Installer\Installer->install()
#8 [ROOT]/administrator/components/com_installer/src/Controller/InstallController.php(52): Joomla\Component\Installer\Administrator\Model\InstallModel->install()
#9 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): Joomla\Component\Installer\Administrator\Controller\InstallController->install()
#10 [ROOT]/libraries/src/Dispatcher/ComponentDispatcher.php(143): Joomla\CMS\MVC\Controller\BaseController->execute()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\ComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-01T12:38:30+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type ParseError thrown with message "syntax error, unexpected token "\", expecting ";"". Stack trace: #0 [ROOT]/tmp/install_692d8c45bc0fb/com_jgive/script.jgive.php(202): com_jgiveInstallerScript->_insertTjNotificationTemplates()
#1 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(159): com_jgiveInstallerScript->postflight()
#2 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(188): Joomla\CMS\Installer\LegacyInstallerScript->__call()
#3 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(114): Joomla\CMS\Installer\LegacyInstallerScript->callOnScript()
#4 [ROOT]/libraries/src/Installer/InstallerAdapter.php(1064): Joomla\CMS\Installer\LegacyInstallerScript->postflight()
#5 [ROOT]/libraries/src/Installer/InstallerAdapter.php(802): Joomla\CMS\Installer\InstallerAdapter->triggerManifestScript()
#6 [ROOT]/libraries/src/Installer/Installer.php(688): Joomla\CMS\Installer\InstallerAdapter->install()
#7 [ROOT]/administrator/components/com_installer/src/Model/InstallModel.php(215): Joomla\CMS\Installer\Installer->install()
#8 [ROOT]/administrator/components/com_installer/src/Controller/InstallController.php(52): Joomla\Component\Installer\Administrator\Model\InstallModel->install()
#9 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): Joomla\Component\Installer\Administrator\Controller\InstallController->install()
#10 [ROOT]/libraries/src/Dispatcher/ComponentDispatcher.php(143): Joomla\CMS\MVC\Controller\BaseController->execute()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\ComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-01T12:38:36+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type ParseError thrown with message "syntax error, unexpected token "\", expecting ";"". Stack trace: #0 [ROOT]/tmp/install_692d8c4bdefad/com_jgive/script.jgive.php(202): com_jgiveInstallerScript->_insertTjNotificationTemplates()
#1 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(159): com_jgiveInstallerScript->postflight()
#2 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(188): Joomla\CMS\Installer\LegacyInstallerScript->__call()
#3 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(114): Joomla\CMS\Installer\LegacyInstallerScript->callOnScript()
#4 [ROOT]/libraries/src/Installer/InstallerAdapter.php(1064): Joomla\CMS\Installer\LegacyInstallerScript->postflight()
#5 [ROOT]/libraries/src/Installer/InstallerAdapter.php(802): Joomla\CMS\Installer\InstallerAdapter->triggerManifestScript()
#6 [ROOT]/libraries/src/Installer/Installer.php(688): Joomla\CMS\Installer\InstallerAdapter->install()
#7 [ROOT]/administrator/components/com_installer/src/Model/InstallModel.php(215): Joomla\CMS\Installer\Installer->install()
#8 [ROOT]/administrator/components/com_installer/src/Controller/InstallController.php(52): Joomla\Component\Installer\Administrator\Model\InstallModel->install()
#9 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): Joomla\Component\Installer\Administrator\Controller\InstallController->install()
#10 [ROOT]/libraries/src/Dispatcher/ComponentDispatcher.php(143): Joomla\CMS\MVC\Controller\BaseController->execute()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\ComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-01T12:38:37+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type ParseError thrown with message "syntax error, unexpected token "\", expecting ";"". Stack trace: #0 [ROOT]/tmp/install_692d8c4d73128/com_jgive/script.jgive.php(202): com_jgiveInstallerScript->_insertTjNotificationTemplates()
#1 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(159): com_jgiveInstallerScript->postflight()
#2 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(188): Joomla\CMS\Installer\LegacyInstallerScript->__call()
#3 [ROOT]/libraries/src/Installer/LegacyInstallerScript.php(114): Joomla\CMS\Installer\LegacyInstallerScript->callOnScript()
#4 [ROOT]/libraries/src/Installer/InstallerAdapter.php(1064): Joomla\CMS\Installer\LegacyInstallerScript->postflight()
#5 [ROOT]/libraries/src/Installer/InstallerAdapter.php(802): Joomla\CMS\Installer\InstallerAdapter->triggerManifestScript()
#6 [ROOT]/libraries/src/Installer/Installer.php(688): Joomla\CMS\Installer\InstallerAdapter->install()
#7 [ROOT]/administrator/components/com_installer/src/Model/InstallModel.php(215): Joomla\CMS\Installer\Installer->install()
#8 [ROOT]/administrator/components/com_installer/src/Controller/InstallController.php(52): Joomla\Component\Installer\Administrator\Model\InstallModel->install()
#9 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): Joomla\Component\Installer\Administrator\Controller\InstallController->install()
#10 [ROOT]/libraries/src/Dispatcher/ComponentDispatcher.php(143): Joomla\CMS\MVC\Controller\BaseController->execute()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\ComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-01T12:41:26+00:00	WARNING 127.0.0.1	jerror	Joomla\Filesystem\File::delete: Failed deleting js
2025-12-01T12:47:04+00:00	WARNING 127.0.0.1	jerror	Joomla\Filesystem\File::delete: Failed deleting js
2025-12-01T13:03:09+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type ParseError thrown with message "syntax error, unexpected token "else"". Stack trace: #0 [ROOT]/libraries/src/Router/SiteRouter.php(575): Joomla\CMS\Extension\LegacyComponent->createRouter()
#1 [ROOT]/libraries/src/Router/SiteRouter.php(406): Joomla\CMS\Router\SiteRouter->getComponentRouter()
#2 [ROOT]/libraries/src/Router/Router.php(446): Joomla\CMS\Router\SiteRouter->buildComponentPreprocess()
#3 [ROOT]/libraries/src/Router/Router.php(202): Joomla\CMS\Router\Router->processBuildRules()
#4 [ROOT]/libraries/src/Router/Route.php(150): Joomla\CMS\Router\Router->build()
#5 [ROOT]/libraries/src/Router/Route.php(99): Joomla\CMS\Router\Route::link()
#6 [ROOT]/modules/mod_menu/src/Helper/MenuHelper.php(156): Joomla\CMS\Router\Route::_()
#7 [ROOT]/modules/mod_menu/src/Dispatcher/Dispatcher.php(61): Joomla\Module\Menu\Site\Helper\MenuHelper->getItems()
#8 [ROOT]/modules/mod_menu/src/Dispatcher/Dispatcher.php(39): Joomla\Module\Menu\Site\Dispatcher\Dispatcher->getLayoutData()
#9 [ROOT]/libraries/src/Helper/ModuleHelper.php(289): Joomla\Module\Menu\Site\Dispatcher\Dispatcher->dispatch()
#10 [ROOT]/libraries/src/Helper/ModuleHelper.php(160): Joomla\CMS\Helper\ModuleHelper::renderRawModule()
#11 [ROOT]/libraries/src/Document/Renderer/Html/ModuleRenderer.php(99): Joomla\CMS\Helper\ModuleHelper::renderModule()
#12 [ROOT]/libraries/src/Document/HtmlDocument.php(681): Joomla\CMS\Document\Renderer\Html\ModuleRenderer->render()
#13 [ROOT]/templates/cassiopeia/index.php(112): Joomla\CMS\Document\HtmlDocument->countModules()
#14 [ROOT]/libraries/src/Document/HtmlDocument.php(731): require('...')
#15 [ROOT]/libraries/src/Document/HtmlDocument.php(785): Joomla\CMS\Document\HtmlDocument->_loadTemplate()
#16 [ROOT]/libraries/src/Document/HtmlDocument.php(622): Joomla\CMS\Document\HtmlDocument->_fetchTemplate()
#17 [ROOT]/libraries/src/Application/CMSApplication.php(1116): Joomla\CMS\Document\HtmlDocument->parse()
#18 [ROOT]/libraries/src/Application/SiteApplication.php(739): Joomla\CMS\Application\CMSApplication->render()
#19 [ROOT]/libraries/src/Application/CMSApplication.php(325): Joomla\CMS\Application\SiteApplication->render()
#20 [ROOT]/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#21 [ROOT]/index.php(51): require_once('...')
#22 {main}
2025-12-01T13:04:25+00:00	WARNING 127.0.0.1	jerror	Joomla\Filesystem\File::delete: Failed deleting js
2025-12-02T05:34:26+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type ParseError thrown with message "syntax error, unexpected token "else"". Stack trace: #0 [ROOT]/libraries/src/Router/SiteRouter.php(575): Joomla\CMS\Extension\LegacyComponent->createRouter()
#1 [ROOT]/libraries/src/Router/SiteRouter.php(406): Joomla\CMS\Router\SiteRouter->getComponentRouter()
#2 [ROOT]/libraries/src/Router/Router.php(446): Joomla\CMS\Router\SiteRouter->buildComponentPreprocess()
#3 [ROOT]/libraries/src/Router/Router.php(202): Joomla\CMS\Router\Router->processBuildRules()
#4 [ROOT]/libraries/src/Router/Route.php(150): Joomla\CMS\Router\Router->build()
#5 [ROOT]/libraries/src/Router/Route.php(99): Joomla\CMS\Router\Route::link()
#6 [ROOT]/modules/mod_menu/src/Helper/MenuHelper.php(156): Joomla\CMS\Router\Route::_()
#7 [ROOT]/modules/mod_menu/src/Dispatcher/Dispatcher.php(61): Joomla\Module\Menu\Site\Helper\MenuHelper->getItems()
#8 [ROOT]/modules/mod_menu/src/Dispatcher/Dispatcher.php(39): Joomla\Module\Menu\Site\Dispatcher\Dispatcher->getLayoutData()
#9 [ROOT]/libraries/src/Helper/ModuleHelper.php(289): Joomla\Module\Menu\Site\Dispatcher\Dispatcher->dispatch()
#10 [ROOT]/libraries/src/Helper/ModuleHelper.php(160): Joomla\CMS\Helper\ModuleHelper::renderRawModule()
#11 [ROOT]/libraries/src/Document/Renderer/Html/ModuleRenderer.php(99): Joomla\CMS\Helper\ModuleHelper::renderModule()
#12 [ROOT]/libraries/src/Document/HtmlDocument.php(681): Joomla\CMS\Document\Renderer\Html\ModuleRenderer->render()
#13 [ROOT]/templates/cassiopeia/index.php(112): Joomla\CMS\Document\HtmlDocument->countModules()
#14 [ROOT]/libraries/src/Document/HtmlDocument.php(731): require('...')
#15 [ROOT]/libraries/src/Document/HtmlDocument.php(785): Joomla\CMS\Document\HtmlDocument->_loadTemplate()
#16 [ROOT]/libraries/src/Document/HtmlDocument.php(622): Joomla\CMS\Document\HtmlDocument->_fetchTemplate()
#17 [ROOT]/libraries/src/Application/CMSApplication.php(1116): Joomla\CMS\Document\HtmlDocument->parse()
#18 [ROOT]/libraries/src/Application/SiteApplication.php(739): Joomla\CMS\Application\CMSApplication->render()
#19 [ROOT]/libraries/src/Application/CMSApplication.php(325): Joomla\CMS\Application\SiteApplication->render()
#20 [ROOT]/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#21 [ROOT]/index.php(51): require_once('...')
#22 {main}
2025-12-02T05:34:35+00:00	INFO 127.0.0.1	updater	Loading information from update site #2 with name "Accredited Joomla! Translations" and URL https://update.joomla.org/language/translationlist_6.xml took 0.12 seconds
2025-12-02T05:34:36+00:00	INFO 127.0.0.1	updater	Loading information from update site #3 with name "Joomla! Update Component" and URL https://update.joomla.org/core/extensions/com_joomlaupdate.xml took 0.83 seconds
2025-12-02T05:34:51+00:00	WARNING 127.0.0.1	jerror	Joomla\Filesystem\File::delete: Failed deleting js
2025-12-02T05:39:31+00:00	WARNING 127.0.0.1	jerror	Could not load button  ();
2025-12-02T05:39:31+00:00	WARNING 127.0.0.1	jerror	Could not load button  ();
2025-12-02T05:39:31+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type UnexpectedValueException thrown with message "Button not defined for type = CSVExport". Stack trace: #0 [ROOT]/libraries/src/Toolbar/Toolbar.php(327): Joomla\CMS\Toolbar\Toolbar->renderButton()
#1 [ROOT]/administrator/modules/mod_toolbar/src/Dispatcher/Dispatcher.php(37): Joomla\CMS\Toolbar\Toolbar->render()
#2 [ROOT]/libraries/src/Dispatcher/AbstractModuleDispatcher.php(63): Joomla\Module\Toolbar\Administrator\Dispatcher\Dispatcher->getLayoutData()
#3 [ROOT]/libraries/src/Helper/ModuleHelper.php(289): Joomla\CMS\Dispatcher\AbstractModuleDispatcher->dispatch()
#4 [ROOT]/libraries/src/Helper/ModuleHelper.php(160): Joomla\CMS\Helper\ModuleHelper::renderRawModule()
#5 [ROOT]/libraries/src/Document/Renderer/Html/ModuleRenderer.php(99): Joomla\CMS\Helper\ModuleHelper::renderModule()
#6 [ROOT]/libraries/src/Document/Renderer/Html/ModulesRenderer.php(51): Joomla\CMS\Document\Renderer\Html\ModuleRenderer->render()
#7 [ROOT]/libraries/src/Document/HtmlDocument.php(575): Joomla\CMS\Document\Renderer\Html\ModulesRenderer->render()
#8 [ROOT]/libraries/src/Document/HtmlDocument.php(894): Joomla\CMS\Document\HtmlDocument->getBuffer()
#9 [ROOT]/libraries/src/Document/HtmlDocument.php(647): Joomla\CMS\Document\HtmlDocument->_renderTemplate()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(1132): Joomla\CMS\Document\HtmlDocument->render()
#11 [ROOT]/libraries/src/Application/AdministratorApplication.php(459): Joomla\CMS\Application\CMSApplication->render()
#12 [ROOT]/libraries/src/Application/CMSApplication.php(325): Joomla\CMS\Application\AdministratorApplication->render()
#13 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#14 [ROOT]/administrator/index.php(32): require_once('...')
#15 {main}
2025-12-02T05:39:40+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "jFile" not found". Stack trace: #0 [ROOT]/administrator/components/com_tjvendors/controllers/vendor.php(114): TjvendorsModelVendor->generateGatewayFields()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjvendorsControllerVendor->generateGatewayFields()
#2 [ROOT]/administrator/components/com_tjvendors/tjvendors.php(47): Joomla\CMS\MVC\Controller\BaseController->execute()
#3 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#4 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#5 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#6 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#7 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#8 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#9 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#10 [ROOT]/administrator/index.php(32): require_once('...')
#11 {main}
2025-12-02T05:43:51+00:00	WARNING 127.0.0.1	jerror	Could not load button  ();
2025-12-02T05:43:51+00:00	WARNING 127.0.0.1	jerror	Could not load button  ();
2025-12-02T05:43:51+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type UnexpectedValueException thrown with message "Button not defined for type = CSVExport". Stack trace: #0 [ROOT]/libraries/src/Toolbar/Toolbar.php(327): Joomla\CMS\Toolbar\Toolbar->renderButton()
#1 [ROOT]/administrator/modules/mod_toolbar/src/Dispatcher/Dispatcher.php(37): Joomla\CMS\Toolbar\Toolbar->render()
#2 [ROOT]/libraries/src/Dispatcher/AbstractModuleDispatcher.php(63): Joomla\Module\Toolbar\Administrator\Dispatcher\Dispatcher->getLayoutData()
#3 [ROOT]/libraries/src/Helper/ModuleHelper.php(289): Joomla\CMS\Dispatcher\AbstractModuleDispatcher->dispatch()
#4 [ROOT]/libraries/src/Helper/ModuleHelper.php(160): Joomla\CMS\Helper\ModuleHelper::renderRawModule()
#5 [ROOT]/libraries/src/Document/Renderer/Html/ModuleRenderer.php(99): Joomla\CMS\Helper\ModuleHelper::renderModule()
#6 [ROOT]/libraries/src/Document/Renderer/Html/ModulesRenderer.php(51): Joomla\CMS\Document\Renderer\Html\ModuleRenderer->render()
#7 [ROOT]/libraries/src/Document/HtmlDocument.php(575): Joomla\CMS\Document\Renderer\Html\ModulesRenderer->render()
#8 [ROOT]/libraries/src/Document/HtmlDocument.php(894): Joomla\CMS\Document\HtmlDocument->getBuffer()
#9 [ROOT]/libraries/src/Document/HtmlDocument.php(647): Joomla\CMS\Document\HtmlDocument->_renderTemplate()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(1132): Joomla\CMS\Document\HtmlDocument->render()
#11 [ROOT]/libraries/src/Application/AdministratorApplication.php(459): Joomla\CMS\Application\CMSApplication->render()
#12 [ROOT]/libraries/src/Application/CMSApplication.php(325): Joomla\CMS\Application\AdministratorApplication->render()
#13 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#14 [ROOT]/administrator/index.php(32): require_once('...')
#15 {main}
2025-12-02T05:49:39+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Failed opening required '[ROOT]/libraries/techjoomla/object/object.php' (include_path='.:/usr/share/php')". Stack trace: #0 [ROOT]/libraries/loader.php(219): include_once()
#1 [ROOT]/components/com_tjfields/helpers/tjfields.php(16): JLoader::import()
#2 [ROOT]/components/com_tjfields/filterFields.php(24): require_once('...')
#3 [ROOT]/components/com_jgive/models/campaignform.php(31): require_once('...')
#4 [ROOT]/administrator/components/com_jgive/models/campaign.php(20): require_once('...')
#5 [ROOT]/administrator/components/com_jgive/controllers/campaigns.php(25): require_once('...')
#6 [ROOT]/libraries/src/MVC/Controller/BaseController.php(332): require_once('...')
#7 [ROOT]/administrator/components/com_jgive/jgive.php(125): Joomla\CMS\MVC\Controller\BaseController::getInstance()
#8 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#9 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#10 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#11 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#13 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#14 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#15 [ROOT]/administrator/index.php(32): require_once('...')
#16 {main}
2025-12-02T05:50:07+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Failed opening required '[ROOT]/libraries/techjoomla/object/object.php' (include_path='.:/usr/share/php')". Stack trace: #0 [ROOT]/libraries/loader.php(219): include_once()
#1 [ROOT]/components/com_tjfields/helpers/tjfields.php(16): JLoader::import()
#2 [ROOT]/components/com_tjfields/filterFields.php(24): require_once('...')
#3 [ROOT]/components/com_jgive/models/campaignform.php(31): require_once('...')
#4 [ROOT]/administrator/components/com_jgive/models/campaign.php(20): require_once('...')
#5 [ROOT]/administrator/components/com_jgive/controllers/campaigns.php(25): require_once('...')
#6 [ROOT]/libraries/src/MVC/Controller/BaseController.php(332): require_once('...')
#7 [ROOT]/administrator/components/com_jgive/jgive.php(125): Joomla\CMS\MVC\Controller\BaseController::getInstance()
#8 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#9 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#10 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#11 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#13 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#14 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#15 [ROOT]/administrator/index.php(32): require_once('...')
#16 {main}
2025-12-02T05:50:22+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "jFile" not found". Stack trace: #0 [ROOT]/administrator/components/com_tjvendors/controllers/vendor.php(114): TjvendorsModelVendor->generateGatewayFields()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjvendorsControllerVendor->generateGatewayFields()
#2 [ROOT]/administrator/components/com_tjvendors/tjvendors.php(47): Joomla\CMS\MVC\Controller\BaseController->execute()
#3 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#4 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#5 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#6 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#7 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#8 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#9 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#10 [ROOT]/administrator/index.php(32): require_once('...')
#11 {main}
2025-12-02T05:50:33+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "Toolbar" not found". Stack trace: #0 [ROOT]/administrator/components/com_jgive/views/donors/view.html.php(87): JGiveViewDonors->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): JGiveViewDonors->display()
#2 [ROOT]/administrator/components/com_jgive/controller.php(45): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): JGiveController->display()
#4 [ROOT]/administrator/components/com_jgive/jgive.php(126): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T05:50:36+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "Toolbar" not found". Stack trace: #0 [ROOT]/administrator/components/com_jgive/views/donors/view.html.php(87): JGiveViewDonors->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): JGiveViewDonors->display()
#2 [ROOT]/administrator/components/com_jgive/controller.php(45): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): JGiveController->display()
#4 [ROOT]/administrator/components/com_jgive/jgive.php(126): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T05:51:12+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Failed opening required '[ROOT]/libraries/techjoomla/object/object.php' (include_path='.:/usr/share/php')". Stack trace: #0 [ROOT]/libraries/loader.php(219): include_once()
#1 [ROOT]/administrator/components/com_tjfields/helpers/tjfields.php(9): JLoader::import()
#2 [ROOT]/administrator/components/com_tjfields/tjfields.php(68): require_once('...')
#3 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#4 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#5 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#6 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#7 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#8 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#9 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#10 [ROOT]/administrator/index.php(32): require_once('...')
#11 {main}
2025-12-02T05:51:18+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Failed opening required '[ROOT]/libraries/techjoomla/object/object.php' (include_path='.:/usr/share/php')". Stack trace: #0 [ROOT]/libraries/loader.php(219): include_once()
#1 [ROOT]/administrator/components/com_tjfields/helpers/tjfields.php(9): JLoader::import()
#2 [ROOT]/administrator/components/com_tjfields/tjfields.php(68): require_once('...')
#3 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#4 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#5 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#6 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#7 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#8 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#9 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#10 [ROOT]/administrator/index.php(32): require_once('...')
#11 {main}
2025-12-02T05:51:27+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Failed opening required '[ROOT]/libraries/techjoomla/object/object.php' (include_path='.:/usr/share/php')". Stack trace: #0 [ROOT]/libraries/loader.php(219): include_once()
#1 [ROOT]/components/com_tjfields/helpers/tjfields.php(16): JLoader::import()
#2 [ROOT]/components/com_tjfields/filterFields.php(24): require_once('...')
#3 [ROOT]/components/com_jgive/models/campaignform.php(31): require_once('...')
#4 [ROOT]/administrator/components/com_jgive/models/campaign.php(20): require_once('...')
#5 [ROOT]/administrator/components/com_jgive/controllers/campaigns.php(25): require_once('...')
#6 [ROOT]/libraries/src/MVC/Controller/BaseController.php(332): require_once('...')
#7 [ROOT]/administrator/components/com_jgive/jgive.php(125): Joomla\CMS\MVC\Controller\BaseController::getInstance()
#8 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#9 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#10 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#11 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#13 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#14 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#15 [ROOT]/administrator/index.php(32): require_once('...')
#16 {main}
2025-12-02T05:51:59+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Failed opening required '[ROOT]/libraries/techjoomla/object/object.php' (include_path='.:/usr/share/php')". Stack trace: #0 [ROOT]/libraries/loader.php(219): include_once()
#1 [ROOT]/administrator/components/com_tjfields/helpers/tjfields.php(9): JLoader::import()
#2 [ROOT]/administrator/components/com_tjfields/tjfields.php(68): require_once('...')
#3 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#4 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#5 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#6 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#7 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#8 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#9 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#10 [ROOT]/administrator/index.php(32): require_once('...')
#11 {main}
2025-12-02T06:07:20+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "ToolbarHelper" not found". Stack trace: #0 [ROOT]/administrator/components/com_tjfields/views/fields/view.html.php(56): TjfieldsViewFields->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewFields->display()
#2 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#4 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T06:07:27+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "JModelLegacy" not found". Stack trace: #0 [ROOT]/administrator/components/com_jgive/models/campaign.php(20): require_once()
#1 [ROOT]/administrator/components/com_jgive/controllers/campaigns.php(25): require_once('...')
#2 [ROOT]/libraries/src/MVC/Controller/BaseController.php(332): require_once('...')
#3 [ROOT]/administrator/components/com_jgive/jgive.php(125): Joomla\CMS\MVC\Controller\BaseController::getInstance()
#4 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#6 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#7 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#9 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#10 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#11 [ROOT]/administrator/index.php(32): require_once('...')
#12 {main}
2025-12-02T06:08:58+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "Toolbar" not found". Stack trace: #0 [ROOT]/administrator/components/com_jgive/views/donors/view.html.php(87): JGiveViewDonors->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): JGiveViewDonors->display()
#2 [ROOT]/administrator/components/com_jgive/controller.php(45): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): JGiveController->display()
#4 [ROOT]/administrator/components/com_jgive/jgive.php(126): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T06:10:06+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "ToolbarHelper" not found". Stack trace: #0 [ROOT]/administrator/components/com_tjfields/views/fields/view.html.php(56): TjfieldsViewFields->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewFields->display()
#2 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#4 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T06:10:37+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "ToolbarHelper" not found". Stack trace: #0 [ROOT]/administrator/components/com_tjfields/views/groups/view.html.php(56): TjfieldsViewGroups->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewGroups->display()
#2 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#4 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T06:11:04+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "HTMLHelperSidebar" not found". Stack trace: #0 [ROOT]/administrator/components/com_tjfields/views/countries/view.html.php(68): TjfieldsViewCountries->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewCountries->display()
#2 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#4 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T06:11:39+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "HTMLHelperSidebar" not found". Stack trace: #0 [ROOT]/administrator/components/com_tjfields/views/regions/view.html.php(86): TjfieldsViewRegions->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewRegions->display()
#2 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#4 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T06:11:44+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "ToolbarHelper" not found". Stack trace: #0 [ROOT]/administrator/components/com_tjfields/views/cities/view.html.php(96): TjfieldsViewCities->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewCities->display()
#2 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#4 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T06:11:57+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "ToolbarHelper" not found". Stack trace: #0 [ROOT]/administrator/components/com_tjfields/views/cities/view.html.php(96): TjfieldsViewCities->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewCities->display()
#2 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#4 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T06:12:16+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "HTMLHelperSidebar" not found". Stack trace: #0 [ROOT]/administrator/components/com_tjfields/views/regions/view.html.php(86): TjfieldsViewRegions->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewRegions->display()
#2 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#4 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T06:16:15+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "JFormField" not found". Stack trace: #0 [ROOT]/libraries/src/Form/FormHelper.php(271): require_once()
#1 [ROOT]/libraries/src/Form/FormHelper.php(136): Joomla\CMS\Form\FormHelper::loadClass()
#2 [ROOT]/libraries/src/Form/FormHelper.php(78): Joomla\CMS\Form\FormHelper::loadType()
#3 [ROOT]/libraries/src/Form/Form.php(1463): Joomla\CMS\Form\FormHelper::loadFieldType()
#4 [ROOT]/libraries/src/Form/Form.php(233): Joomla\CMS\Form\Form->loadField()
#5 [ROOT]/libraries/src/Form/Form.php(544): Joomla\CMS\Form\Form->getField()
#6 [ROOT]/administrator/components/com_jgive/views/campaign/tmpl/edit_details_bs5.php(156): Joomla\CMS\Form\Form->renderField()
#7 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#8 [ROOT]/administrator/components/com_jgive/views/campaign/tmpl/edit_bs5.php(47): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#9 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#10 [ROOT]/administrator/components/com_jgive/views/campaign/tmpl/edit.php(20): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#11 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#12 [ROOT]/libraries/src/MVC/View/HtmlView.php(204): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#13 [ROOT]/administrator/components/com_jgive/views/campaign/view.html.php(144): Joomla\CMS\MVC\View\HtmlView->display()
#14 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): JGiveViewCampaign->display()
#15 [ROOT]/administrator/components/com_jgive/controller.php(45): Joomla\CMS\MVC\Controller\BaseController->display()
#16 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): JGiveController->display()
#17 [ROOT]/administrator/components/com_jgive/jgive.php(126): Joomla\CMS\MVC\Controller\BaseController->execute()
#18 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#19 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#20 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#21 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#22 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#23 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#24 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#25 [ROOT]/administrator/index.php(32): require_once('...')
#26 {main}
2025-12-02T06:16:25+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "HTMLHelperSidebar" not found". Stack trace: #0 [ROOT]/administrator/components/com_jgive/views/donors/view.html.php(88): JGiveViewDonors->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): JGiveViewDonors->display()
#2 [ROOT]/administrator/components/com_jgive/controller.php(45): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): JGiveController->display()
#4 [ROOT]/administrator/components/com_jgive/jgive.php(126): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T06:16:50+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "jFactory" not found". Stack trace: #0 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include()
#1 [ROOT]/administrator/components/com_tjfields/views/fields/tmpl/default.php(20): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#2 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#3 [ROOT]/libraries/src/MVC/View/HtmlView.php(204): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#4 [ROOT]/administrator/components/com_tjfields/views/fields/view.html.php(63): Joomla\CMS\MVC\View\HtmlView->display()
#5 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewFields->display()
#6 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#7 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#8 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#9 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#10 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-02T06:17:04+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "ToolbarHelper" not found". Stack trace: #0 [ROOT]/administrator/components/com_tjfields/views/cities/view.html.php(96): TjfieldsViewCities->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewCities->display()
#2 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#4 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T06:17:28+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "JFormField" not found". Stack trace: #0 [ROOT]/libraries/src/Form/FormHelper.php(271): require_once()
#1 [ROOT]/libraries/src/Form/FormHelper.php(136): Joomla\CMS\Form\FormHelper::loadClass()
#2 [ROOT]/libraries/src/Form/FormHelper.php(78): Joomla\CMS\Form\FormHelper::loadType()
#3 [ROOT]/libraries/src/Form/Form.php(1463): Joomla\CMS\Form\FormHelper::loadFieldType()
#4 [ROOT]/libraries/src/Form/Form.php(233): Joomla\CMS\Form\Form->loadField()
#5 [ROOT]/libraries/src/Form/Form.php(544): Joomla\CMS\Form\Form->getField()
#6 [ROOT]/administrator/components/com_jgive/views/campaign/tmpl/edit_details_bs5.php(156): Joomla\CMS\Form\Form->renderField()
#7 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#8 [ROOT]/administrator/components/com_jgive/views/campaign/tmpl/edit_bs5.php(47): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#9 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#10 [ROOT]/administrator/components/com_jgive/views/campaign/tmpl/edit.php(20): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#11 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#12 [ROOT]/libraries/src/MVC/View/HtmlView.php(204): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#13 [ROOT]/administrator/components/com_jgive/views/campaign/view.html.php(144): Joomla\CMS\MVC\View\HtmlView->display()
#14 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): JGiveViewCampaign->display()
#15 [ROOT]/administrator/components/com_jgive/controller.php(45): Joomla\CMS\MVC\Controller\BaseController->display()
#16 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): JGiveController->display()
#17 [ROOT]/administrator/components/com_jgive/jgive.php(126): Joomla\CMS\MVC\Controller\BaseController->execute()
#18 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#19 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#20 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#21 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#22 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#23 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#24 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#25 [ROOT]/administrator/index.php(32): require_once('...')
#26 {main}
2025-12-02T06:18:10+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "HTMLHelperSidebar" not found". Stack trace: #0 [ROOT]/administrator/components/com_jgive/views/donors/view.html.php(88): JGiveViewDonors->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): JGiveViewDonors->display()
#2 [ROOT]/administrator/components/com_jgive/controller.php(45): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): JGiveController->display()
#4 [ROOT]/administrator/components/com_jgive/jgive.php(126): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T06:18:40+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "jFactory" not found". Stack trace: #0 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include()
#1 [ROOT]/administrator/components/com_tjfields/views/fields/tmpl/default.php(20): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#2 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#3 [ROOT]/libraries/src/MVC/View/HtmlView.php(204): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#4 [ROOT]/administrator/components/com_tjfields/views/fields/view.html.php(63): Joomla\CMS\MVC\View\HtmlView->display()
#5 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewFields->display()
#6 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#7 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#8 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#9 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#10 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-02T06:19:06+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "JFormField" not found". Stack trace: #0 [ROOT]/libraries/src/Form/FormHelper.php(271): require_once()
#1 [ROOT]/libraries/src/Form/FormHelper.php(136): Joomla\CMS\Form\FormHelper::loadClass()
#2 [ROOT]/libraries/src/Form/FormHelper.php(78): Joomla\CMS\Form\FormHelper::loadType()
#3 [ROOT]/libraries/src/Form/Form.php(1463): Joomla\CMS\Form\FormHelper::loadFieldType()
#4 [ROOT]/libraries/src/Form/Form.php(233): Joomla\CMS\Form\Form->loadField()
#5 [ROOT]/libraries/src/Form/Form.php(488): Joomla\CMS\Form\Form->getField()
#6 [ROOT]/administrator/components/com_tjfields/views/group/tmpl/edit_bs5.php(77): Joomla\CMS\Form\Form->getLabel()
#7 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#8 [ROOT]/administrator/components/com_tjfields/views/group/tmpl/edit.php(20): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#9 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#10 [ROOT]/libraries/src/MVC/View/HtmlView.php(204): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#11 [ROOT]/administrator/components/com_tjfields/views/group/view.html.php(53): Joomla\CMS\MVC\View\HtmlView->display()
#12 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewGroup->display()
#13 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#14 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#15 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#16 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#17 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#18 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#19 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#20 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#21 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#22 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#23 [ROOT]/administrator/index.php(32): require_once('...')
#24 {main}
2025-12-02T06:19:35+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "jFactory" not found". Stack trace: #0 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include()
#1 [ROOT]/administrator/components/com_tjfields/views/fields/tmpl/default.php(20): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#2 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#3 [ROOT]/libraries/src/MVC/View/HtmlView.php(204): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#4 [ROOT]/administrator/components/com_tjfields/views/fields/view.html.php(63): Joomla\CMS\MVC\View\HtmlView->display()
#5 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewFields->display()
#6 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#7 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#8 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#9 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#10 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-02T06:19:42+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "JFormField" not found". Stack trace: #0 [ROOT]/libraries/src/Form/FormHelper.php(271): require_once()
#1 [ROOT]/libraries/src/Form/FormHelper.php(136): Joomla\CMS\Form\FormHelper::loadClass()
#2 [ROOT]/libraries/src/Form/FormHelper.php(78): Joomla\CMS\Form\FormHelper::loadType()
#3 [ROOT]/libraries/src/Form/Form.php(1463): Joomla\CMS\Form\FormHelper::loadFieldType()
#4 [ROOT]/libraries/src/Form/Form.php(233): Joomla\CMS\Form\Form->loadField()
#5 [ROOT]/libraries/src/Form/Form.php(488): Joomla\CMS\Form\Form->getField()
#6 [ROOT]/administrator/components/com_tjfields/views/group/tmpl/edit_bs5.php(77): Joomla\CMS\Form\Form->getLabel()
#7 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#8 [ROOT]/administrator/components/com_tjfields/views/group/tmpl/edit.php(20): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#9 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#10 [ROOT]/libraries/src/MVC/View/HtmlView.php(204): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#11 [ROOT]/administrator/components/com_tjfields/views/group/view.html.php(53): Joomla\CMS\MVC\View\HtmlView->display()
#12 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewGroup->display()
#13 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#14 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#15 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#16 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#17 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#18 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#19 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#20 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#21 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#22 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#23 [ROOT]/administrator/index.php(32): require_once('...')
#24 {main}
2025-12-02T06:19:44+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "jFactory" not found". Stack trace: #0 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include()
#1 [ROOT]/administrator/components/com_tjfields/views/fields/tmpl/default.php(20): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#2 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#3 [ROOT]/libraries/src/MVC/View/HtmlView.php(204): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#4 [ROOT]/administrator/components/com_tjfields/views/fields/view.html.php(63): Joomla\CMS\MVC\View\HtmlView->display()
#5 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewFields->display()
#6 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#7 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#8 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#9 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#10 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-02T06:19:48+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "ToolbarHelper" not found". Stack trace: #0 [ROOT]/administrator/components/com_tjfields/views/country/view.html.php(53): TjfieldsViewCountry->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewCountry->display()
#2 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#4 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T06:20:18+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "jFactory" not found". Stack trace: #0 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include()
#1 [ROOT]/administrator/components/com_tjfields/views/fields/tmpl/default.php(20): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#2 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#3 [ROOT]/libraries/src/MVC/View/HtmlView.php(204): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#4 [ROOT]/administrator/components/com_tjfields/views/fields/view.html.php(63): Joomla\CMS\MVC\View\HtmlView->display()
#5 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewFields->display()
#6 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#7 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#8 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#9 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#10 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-02T06:20:54+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "JFormField" not found". Stack trace: #0 [ROOT]/libraries/src/Form/FormHelper.php(271): require_once()
#1 [ROOT]/libraries/src/Form/FormHelper.php(136): Joomla\CMS\Form\FormHelper::loadClass()
#2 [ROOT]/libraries/src/Form/FormHelper.php(78): Joomla\CMS\Form\FormHelper::loadType()
#3 [ROOT]/libraries/src/Form/Form.php(1463): Joomla\CMS\Form\FormHelper::loadFieldType()
#4 [ROOT]/libraries/src/Form/Form.php(233): Joomla\CMS\Form\Form->loadField()
#5 [ROOT]/libraries/src/Form/Form.php(488): Joomla\CMS\Form\Form->getField()
#6 [ROOT]/administrator/components/com_tjfields/views/group/tmpl/edit_bs5.php(77): Joomla\CMS\Form\Form->getLabel()
#7 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#8 [ROOT]/administrator/components/com_tjfields/views/group/tmpl/edit.php(20): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#9 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#10 [ROOT]/libraries/src/MVC/View/HtmlView.php(204): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#11 [ROOT]/administrator/components/com_tjfields/views/group/view.html.php(53): Joomla\CMS\MVC\View\HtmlView->display()
#12 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewGroup->display()
#13 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#14 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#15 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#16 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#17 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#18 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#19 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#20 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#21 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#22 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#23 [ROOT]/administrator/index.php(32): require_once('...')
#24 {main}
2025-12-02T06:20:57+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "jFactory" not found". Stack trace: #0 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include()
#1 [ROOT]/administrator/components/com_tjfields/views/fields/tmpl/default.php(20): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#2 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#3 [ROOT]/libraries/src/MVC/View/HtmlView.php(204): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#4 [ROOT]/administrator/components/com_tjfields/views/fields/view.html.php(63): Joomla\CMS\MVC\View\HtmlView->display()
#5 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewFields->display()
#6 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#7 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#8 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#9 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#10 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#11 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#13 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#14 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#15 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#16 [ROOT]/administrator/index.php(32): require_once('...')
#17 {main}
2025-12-02T06:21:01+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "ToolbarHelper" not found". Stack trace: #0 [ROOT]/administrator/components/com_tjfields/views/region/view.html.php(53): TjfieldsViewRegion->addToolbar()
#1 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): TjfieldsViewRegion->display()
#2 [ROOT]/administrator/components/com_tjfields/controller.php(62): Joomla\CMS\MVC\Controller\BaseController->display()
#3 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): TjfieldsController->display()
#4 [ROOT]/administrator/components/com_tjfields/tjfields.php(80): Joomla\CMS\MVC\Controller\BaseController->execute()
#5 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#6 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#7 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#8 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#9 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#10 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#11 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#12 [ROOT]/administrator/index.php(32): require_once('...')
#13 {main}
2025-12-02T06:23:22+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "JFormField" not found". Stack trace: #0 [ROOT]/libraries/src/Form/FormHelper.php(271): require_once()
#1 [ROOT]/libraries/src/Form/FormHelper.php(136): Joomla\CMS\Form\FormHelper::loadClass()
#2 [ROOT]/libraries/src/Form/FormHelper.php(78): Joomla\CMS\Form\FormHelper::loadType()
#3 [ROOT]/libraries/src/Form/Form.php(1463): Joomla\CMS\Form\FormHelper::loadFieldType()
#4 [ROOT]/libraries/src/Form/Form.php(446): Joomla\CMS\Form\Form->loadField()
#5 [ROOT]/layouts/joomla/form/field/subform/repeatable/section.php(47): Joomla\CMS\Form\Form->getGroup()
#6 [ROOT]/libraries/src/Layout/FileLayout.php(128): include('...')
#7 [ROOT]/libraries/src/Layout/FileLayout.php(636): Joomla\CMS\Layout\FileLayout->render()
#8 [ROOT]/layouts/joomla/form/field/subform/repeatable.php(70): Joomla\CMS\Layout\FileLayout->sublayout()
#9 [ROOT]/libraries/src/Layout/FileLayout.php(128): include('...')
#10 [ROOT]/libraries/src/Form/Field/SubformField.php(274): Joomla\CMS\Layout\FileLayout->render()
#11 [ROOT]/libraries/src/Form/FormField.php(1070): Joomla\CMS\Form\Field\SubformField->getInput()
#12 [ROOT]/libraries/src/Form/Form.php(547): Joomla\CMS\Form\FormField->renderField()
#13 [ROOT]/administrator/components/com_jgive/views/campaign/tmpl/edit_bs5.php(58): Joomla\CMS\Form\Form->renderField()
#14 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#15 [ROOT]/administrator/components/com_jgive/views/campaign/tmpl/edit.php(20): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#16 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#17 [ROOT]/libraries/src/MVC/View/HtmlView.php(204): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#18 [ROOT]/administrator/components/com_jgive/views/campaign/view.html.php(144): Joomla\CMS\MVC\View\HtmlView->display()
#19 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): JGiveViewCampaign->display()
#20 [ROOT]/administrator/components/com_jgive/controller.php(45): Joomla\CMS\MVC\Controller\BaseController->display()
#21 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): JGiveController->display()
#22 [ROOT]/administrator/components/com_jgive/jgive.php(126): Joomla\CMS\MVC\Controller\BaseController->execute()
#23 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#24 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#25 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#26 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#27 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#28 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#29 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#30 [ROOT]/administrator/index.php(32): require_once('...')
#31 {main}
2025-12-02T06:23:43+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Class "JFormField" not found". Stack trace: #0 [ROOT]/libraries/src/Form/FormHelper.php(271): require_once()
#1 [ROOT]/libraries/src/Form/FormHelper.php(136): Joomla\CMS\Form\FormHelper::loadClass()
#2 [ROOT]/libraries/src/Form/FormHelper.php(78): Joomla\CMS\Form\FormHelper::loadType()
#3 [ROOT]/libraries/src/Form/Form.php(1463): Joomla\CMS\Form\FormHelper::loadFieldType()
#4 [ROOT]/libraries/src/Form/Form.php(446): Joomla\CMS\Form\Form->loadField()
#5 [ROOT]/layouts/joomla/form/field/subform/repeatable/section.php(47): Joomla\CMS\Form\Form->getGroup()
#6 [ROOT]/libraries/src/Layout/FileLayout.php(128): include('...')
#7 [ROOT]/libraries/src/Layout/FileLayout.php(636): Joomla\CMS\Layout\FileLayout->render()
#8 [ROOT]/layouts/joomla/form/field/subform/repeatable.php(70): Joomla\CMS\Layout\FileLayout->sublayout()
#9 [ROOT]/libraries/src/Layout/FileLayout.php(128): include('...')
#10 [ROOT]/libraries/src/Form/Field/SubformField.php(274): Joomla\CMS\Layout\FileLayout->render()
#11 [ROOT]/libraries/src/Form/FormField.php(1070): Joomla\CMS\Form\Field\SubformField->getInput()
#12 [ROOT]/libraries/src/Form/Form.php(547): Joomla\CMS\Form\FormField->renderField()
#13 [ROOT]/administrator/components/com_jgive/views/campaign/tmpl/edit_bs5.php(58): Joomla\CMS\Form\Form->renderField()
#14 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#15 [ROOT]/administrator/components/com_jgive/views/campaign/tmpl/edit.php(20): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#16 [ROOT]/libraries/src/MVC/View/HtmlView.php(416): include('...')
#17 [ROOT]/libraries/src/MVC/View/HtmlView.php(204): Joomla\CMS\MVC\View\HtmlView->loadTemplate()
#18 [ROOT]/administrator/components/com_jgive/views/campaign/view.html.php(144): Joomla\CMS\MVC\View\HtmlView->display()
#19 [ROOT]/libraries/src/MVC/Controller/BaseController.php(697): JGiveViewCampaign->display()
#20 [ROOT]/administrator/components/com_jgive/controller.php(45): Joomla\CMS\MVC\Controller\BaseController->display()
#21 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): JGiveController->display()
#22 [ROOT]/administrator/components/com_jgive/jgive.php(126): Joomla\CMS\MVC\Controller\BaseController->execute()
#23 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#24 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#25 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#26 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#27 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#28 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#29 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#30 [ROOT]/administrator/index.php(32): require_once('...')
#31 {main}
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sending with mail()
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sendmail path: /usr/sbin/sendmail -t -i
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Envelope sender: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: To: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Subject: New vendor "admin" has registered on Jgive Test
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Headers: Date: Tue, 2 Dec 2025 06:27:46 +0000
From: Jgive Test <rohit.kodam@techburner.com>
Message-ID: <KXW8H2Ud4MzFXTjn7zV30W18llK66nnqxsNMnQXR28@ttpl-rt-234-php83.local>
MIME-Version: 1.0
Content-Type: text/html; charset=utf-8


2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Additional params: -frohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Result: false
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Could not instantiate mail function.
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sending with mail()
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sendmail path: /usr/sbin/sendmail -t -i
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Envelope sender: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: To: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Subject: New vendor "admin" has registered on Jgive Test
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Headers: Date: Tue, 2 Dec 2025 06:27:46 +0000
From: Jgive Test <rohit.kodam@techburner.com>
Message-ID: <sNOESpzWkktxOxMcpRmLBrTlGYkjDTz5jlukokywl2U@ttpl-rt-234-php83.local>
MIME-Version: 1.0
Content-Type: text/html; charset=utf-8


2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Additional params: -frohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Result: false
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Could not instantiate mail function.
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sending with mail()
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sendmail path: /usr/sbin/sendmail -t -i
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Envelope sender: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: To: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Subject: =?us-ascii?Q?Your_vendor_registration_at_"Jgive_Test"_is_com?=
 =?us-ascii?Q?plete?=
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Headers: Date: Tue, 2 Dec 2025 06:27:46 +0000
From: Jgive Test <rohit.kodam@techburner.com>
Message-ID: <YtZQ7JCavo67LjI16gqL6FnD0rBqFAx908bugG9Rz4@ttpl-rt-234-php83.local>
MIME-Version: 1.0
Content-Type: text/html; charset=utf-8


2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Additional params: -frohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Result: false
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Could not instantiate mail function.
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sending with mail()
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sendmail path: /usr/sbin/sendmail -t -i
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Envelope sender: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: To: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Subject: =?us-ascii?Q?Your_vendor_registration_at_"Jgive_Test"_is_com?=
 =?us-ascii?Q?plete?=
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Headers: Date: Tue, 2 Dec 2025 06:27:46 +0000
From: Jgive Test <rohit.kodam@techburner.com>
Message-ID: <EwNHhcyMYy85demkLiecPIlZphmZ1yyxIBd2hVSvO6g@ttpl-rt-234-php83.local>
MIME-Version: 1.0
Content-Type: text/html; charset=utf-8


2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Additional params: -frohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Result: false
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Could not instantiate mail function.
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sending with mail()
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sendmail path: /usr/sbin/sendmail -t -i
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Envelope sender: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: To: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Subject: =?us-ascii?Q?New_campaign_"Rohit"_is_created_successfully__o?=
 =?us-ascii?Q?n_Jgive_Test?=
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Headers: Date: Tue, 2 Dec 2025 06:27:46 +0000
From: Jgive Test <rohit.kodam@techburner.com>
Message-ID: <LdY5SMRQd5HYxHf5cvSb9st2LEZPGva6GUko2vp0js8@ttpl-rt-234-php83.local>
MIME-Version: 1.0
Content-Type: text/html; charset=utf-8


2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Additional params: -frohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Result: false
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Could not instantiate mail function.
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sending with mail()
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sendmail path: /usr/sbin/sendmail -t -i
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Envelope sender: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: To: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Subject: =?us-ascii?Q?New_campaign_"Rohit"_is_created_successfully__o?=
 =?us-ascii?Q?n_Jgive_Test?=
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Headers: Date: Tue, 2 Dec 2025 06:27:46 +0000
From: Jgive Test <rohit.kodam@techburner.com>
Message-ID: <CmQPcXof8m3NKCTfUgClfZBk1vWJBBPivimBa5lm8@ttpl-rt-234-php83.local>
MIME-Version: 1.0
Content-Type: text/html; charset=utf-8


2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Additional params: -frohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Result: false
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Could not instantiate mail function.
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sending with mail()
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sendmail path: /usr/sbin/sendmail -t -i
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Envelope sender: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: To: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Subject: =?us-ascii?Q?Your_campaign_"Rohit"_is_created_successfully__?=
 =?us-ascii?Q?on_Jgive_Test?=
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Headers: Date: Tue, 2 Dec 2025 06:27:46 +0000
From: Jgive Test <rohit.kodam@techburner.com>
Message-ID: <CnpJNP2CcKOquPIuMjxnQomSAvzkA4S4ik2HfkYKsn4@ttpl-rt-234-php83.local>
MIME-Version: 1.0
Content-Type: text/html; charset=utf-8


2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Additional params: -frohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Result: false
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Could not instantiate mail function.
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sending with mail()
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sendmail path: /usr/sbin/sendmail -t -i
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Envelope sender: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: To: rohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Subject: =?us-ascii?Q?Your_campaign_"Rohit"_is_created_successfully__?=
 =?us-ascii?Q?on_Jgive_Test?=
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Headers: Date: Tue, 2 Dec 2025 06:27:46 +0000
From: Jgive Test <rohit.kodam@techburner.com>
Message-ID: <GI1TiTKGLQT1QByD2gtnr22KfgjzHjGeA5oi19Rw@ttpl-rt-234-php83.local>
MIME-Version: 1.0
Content-Type: text/html; charset=utf-8


2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Additional params: -frohit.kodam@techburner.com
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Result: false
2025-12-02T06:27:46+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Could not instantiate mail function.
2025-12-02T06:27:46+00:00	CRITICAL 127.0.0.1	error	Uncaught Throwable of type Error thrown with message "Call to a member function getCampaignUrl() on null". Stack trace: #0 [ROOT]/plugins/system/jgiveactivities/jgiveactivities.php(282): PlgSystemJgiveActivitiesHelper->addCampaignActivity()
#1 [ROOT]/libraries/src/Plugin/CMSPlugin.php(386): PlgSystemJgiveActivities->onAfterJGCampaignCreate()
#2 [ROOT]/libraries/vendor/joomla/event/src/Dispatcher.php(454): Joomla\CMS\Plugin\CMSPlugin->Joomla\CMS\Plugin\{closure}()
#3 [ROOT]/libraries/src/Application/EventAware.php(111): Joomla\Event\Dispatcher->dispatch()
#4 [ROOT]/components/com_jgive/models/campaignform.php(845): Joomla\CMS\Application\WebApplication->triggerEvent()
#5 [ROOT]/administrator/components/com_jgive/controllers/campaign.php(192): JGiveModelCampaignForm->save()
#6 [ROOT]/libraries/src/MVC/Controller/BaseController.php(730): JGiveControllerCampaign->save()
#7 [ROOT]/administrator/components/com_jgive/jgive.php(126): Joomla\CMS\MVC\Controller\BaseController->execute()
#8 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(71): require_once('...')
#9 [ROOT]/libraries/src/Dispatcher/LegacyComponentDispatcher.php(73): Joomla\CMS\Dispatcher\LegacyComponentDispatcher::Joomla\CMS\Dispatcher\{closure}()
#10 [ROOT]/libraries/src/Component/ComponentHelper.php(361): Joomla\CMS\Dispatcher\LegacyComponentDispatcher->dispatch()
#11 [ROOT]/libraries/src/Application/AdministratorApplication.php(150): Joomla\CMS\Component\ComponentHelper::renderComponent()
#12 [ROOT]/libraries/src/Application/AdministratorApplication.php(205): Joomla\CMS\Application\AdministratorApplication->dispatch()
#13 [ROOT]/libraries/src/Application/CMSApplication.php(320): Joomla\CMS\Application\AdministratorApplication->doExecute()
#14 [ROOT]/administrator/includes/app.php(58): Joomla\CMS\Application\CMSApplication->execute()
#15 [ROOT]/administrator/index.php(32): require_once('...')
#16 {main}
2025-12-02T06:29:00+00:00	INFO 127.0.0.1	controller	Holding edit ID com_jgive.edit.campaign.1 Array (     [0] => 1 ) 
2025-12-02T06:29:30+00:00	INFO 127.0.0.1	controller	Releasing edit ID com_jgive.edit.campaign.1 Array ( ) 
2025-12-02T06:31:23+00:00	INFO 127.0.0.1	controller	Holding edit ID com_jgive.edit.campaign.1 Array (     [0] => 1 ) 
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sending with mail()
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sendmail path: /usr/sbin/sendmail -t -i
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Envelope sender: rohit.kodam@techburner.com
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: To: rohit.kodam@techburner.com
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Subject: Campaign "Rohit" on Jgive Test has been edited
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Headers: Date: Tue, 2 Dec 2025 06:31:25 +0000
From: Jgive Test <rohit.kodam@techburner.com>
Message-ID: <PdluBdKr9Uj5jdNQMGwkTMNtBeRxZ1AOfMOaSvc0@ttpl-rt-234-php83.local>
MIME-Version: 1.0
Content-Type: text/html; charset=utf-8


2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Additional params: -frohit.kodam@techburner.com
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Result: false
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Could not instantiate mail function.
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sending with mail()
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sendmail path: /usr/sbin/sendmail -t -i
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Envelope sender: rohit.kodam@techburner.com
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: To: rohit.kodam@techburner.com
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Subject: Campaign "Rohit" on Jgive Test has been edited
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Headers: Date: Tue, 2 Dec 2025 06:31:25 +0000
From: Jgive Test <rohit.kodam@techburner.com>
Message-ID: <02clE16EGzHfkMT7qwlFf53hBlLDEHt5tHF4JxSDaTw@ttpl-rt-234-php83.local>
MIME-Version: 1.0
Content-Type: text/html; charset=utf-8


2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Additional params: -frohit.kodam@techburner.com
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Result: false
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Could not instantiate mail function.
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sending with mail()
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sendmail path: /usr/sbin/sendmail -t -i
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Envelope sender: rohit.kodam@techburner.com
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: To: rohit.kodam@techburner.com
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Subject: =?us-ascii?Q?Campaign_"Rohit"_on_Jgive_Test_has_been_edited_?=
 =?us-ascii?Q?successfully?=
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Headers: Date: Tue, 2 Dec 2025 06:31:25 +0000
From: Jgive Test <rohit.kodam@techburner.com>
Message-ID: <uwQSNelqIuWKEU3IIi2jiEresUOFWi5njFyV1cCZPNs@ttpl-rt-234-php83.local>
MIME-Version: 1.0
Content-Type: text/html; charset=utf-8


2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Additional params: -frohit.kodam@techburner.com
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Result: false
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Could not instantiate mail function.
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sending with mail()
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Sendmail path: /usr/sbin/sendmail -t -i
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Envelope sender: rohit.kodam@techburner.com
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: To: rohit.kodam@techburner.com
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Subject: =?us-ascii?Q?Campaign_"Rohit"_on_Jgive_Test_has_been_edited_?=
 =?us-ascii?Q?successfully?=
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Headers: Date: Tue, 2 Dec 2025 06:31:25 +0000
From: Jgive Test <rohit.kodam@techburner.com>
Message-ID: <dgCO1QbSFURDqX4Nmkk7ZzukMypxQTODxUjWXacV3M@ttpl-rt-234-php83.local>
MIME-Version: 1.0
Content-Type: text/html; charset=utf-8


2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Additional params: -frohit.kodam@techburner.com
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Result: false
2025-12-02T06:31:25+00:00	ERROR 127.0.0.1	mail	Error in Mail API: Could not instantiate mail function.
