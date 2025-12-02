<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Site\Helper;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;

class LegacyCompat
{
    public static function getModel(string $name, ?string $prefix = null, $options = null)
    {
        try {
            $container = Factory::getContainer();
            if ($container->has(MVCFactoryInterface::class)) {
                $mvcFactory = $container->get(MVCFactoryInterface::class);

                // Try site model namespace
                $model = $mvcFactory->createModel($name, 'TechJoomla\\Component\\Jgive\\Site\\Model');

                if ($model) {
                    return $model;
                }
            }
        } catch (\Throwable $e) {
            // ignore and fall back
        }

        return \\TechJoomla\Component\Jgive\Site\Helper\LegacyCompat::getModel($name, $prefix, $options);
    }
}
