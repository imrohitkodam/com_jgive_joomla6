<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Service;

use Joomla\CMS\Component\Router\RouterFactoryInterface;
use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory;
use Joomla\CMS\Extension\Service\Provider\RouterFactory;
use Joomla\CMS\MVC\Factory\ModelFactory;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use TechJoomla\Component\Jgive\Administrator\Extension\JgiveComponent;

/**
 * Service provider for JGive component (Administrator).
 *
 * @since 4.1.0
 */
return new class implements ServiceProviderInterface {
	/**
	 * Register services
	 *
	 * @param   Container  $container  The DI container.
	 *
	 * @return  void
	 *
	 * @since   4.1.0
	 */
	public function register(Container $container): void
	{
		$container->registerServiceProvider(new ComponentDispatcherFactory('com_jgive'));
		$container->registerServiceProvider(new RouterFactory('com_jgive'));

		$container->set(
			ComponentInterface::class,
			function (Container $container) {
				$component = new JgiveComponent(
					$container->get(ComponentDispatcherFactoryInterface::class)
				);

				$component->setMVCFactory($container->get(ModelFactory::class));
				$component->setRouterFactory($container->get(RouterFactoryInterface::class));

				return $component;
			}
		);
	}
};
