<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Helper;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;

class LegacyCompat
{
    /**
     * Try to create a model using the MVCFactory; fall back to \TechJoomla\Component\Jgive\Administrator\Helper\LegacyCompat::getModel
     *
     * @param string $name
     * @param string|null $prefix
     * @param array|null $options
     * @return mixed
     */
    public static function getModel(string $name, ?string $prefix = null, $options = null)
    {
        try {
            $container = Factory::getContainer();
            if ($container->has(MVCFactoryInterface::class)) {
                $mvcFactory = $container->get(MVCFactoryInterface::class);

                // Try administrator model namespace first
                $namespace = "TechJoomla\\Component\\Jgive\\Administrator\\Model";
                $model = $mvcFactory->createModel($name, $namespace);

                if ($model) {
                    return $model;
                }
            }
        } catch (\Throwable $e) {
            // ignore and fall back
        }

        // Fallback to legacy method - use JLoader for backward compatibility
        $modelClass = $prefix . $name;
        if (class_exists($modelClass)) {
            return new $modelClass($options);
        }

        // Try with default prefix
        $defaultModelClass = 'JgiveModel' . $name;
        if (class_exists($defaultModelClass)) {
            return new $defaultModelClass($options);
        }

        return null;
    }
}
