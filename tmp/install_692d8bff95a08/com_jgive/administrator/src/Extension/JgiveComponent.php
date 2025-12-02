<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Extension;

use Joomla\CMS\Component\Router\RouterFactoryInterface;
use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\Component;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;

/**
 * JGive Component class.
 *
 * @since 4.1.0
 */
class JgiveComponent extends Component
{
	/**
	 * Router factory instance.
	 *
	 * @var RouterFactoryInterface|null
	 *
	 * @since 4.1.0
	 */
	private ?RouterFactoryInterface $routerFactory = null;

	/**
	 * MVC Factory instance.
	 *
	 * @var MVCFactoryInterface|null
	 *
	 * @since 4.1.0
	 */
	private ?MVCFactoryInterface $mvcFactory = null;

	/**
	 * Component constructor.
	 *
	 * @param   ComponentDispatcherFactoryInterface  $dispatcherFactory  The dispatcher factory.
	 *
	 * @since   4.1.0
	 */
	public function __construct(ComponentDispatcherFactoryInterface $dispatcherFactory)
	{
		// Set dispatcher factory
		$this->dispatcherFactory = $dispatcherFactory;
	}

	/**
	 * Set the router factory.
	 *
	 * @param   RouterFactoryInterface  $routerFactory  The router factory.
	 *
	 * @return  void
	 *
	 * @since   4.1.0
	 */
	public function setRouterFactory(RouterFactoryInterface $routerFactory): void
	{
		$this->routerFactory = $routerFactory;
	}

	/**
	 * Get the router factory.
	 *
	 * @return  RouterFactoryInterface|null
	 *
	 * @since   4.1.0
	 */
	public function getRouterFactory(): ?RouterFactoryInterface
	{
		return $this->routerFactory;
	}

	/**
	 * Set the MVC factory.
	 *
	 * @param   MVCFactoryInterface  $mvcFactory  The MVC factory.
	 *
	 * @return  void
	 *
	 * @since   4.1.0
	 */
	public function setMVCFactory(MVCFactoryInterface $mvcFactory): void
	{
		$this->mvcFactory = $mvcFactory;
	}

	/**
	 * Get the MVC factory.
	 *
	 * @return  MVCFactoryInterface|null
	 *
	 * @since   4.1.0
	 */
	public function getMVCFactory(): ?MVCFactoryInterface
	{
		return $this->mvcFactory;
	}
}
