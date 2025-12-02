<?php

declare(strict_types=1);

namespace TechJoomla\Component\Jgive\Administrator\Helper;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
die('LegacyCompat.php loaded');
class LegacyCompat
{
    /**
     * Try to create a model using the MVCFactory; fall back to BaseDatabaseModel::getInstance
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
                $model = $mvcFactory->createModel($name, 'Administrator');

                if ($model) {
                    return $model;
                }
            }
        } catch (\Throwable $e) {
            // ignore and fall back
        }

        // Fallback to legacy BaseDatabaseModel::getInstance
        BaseDatabaseModel::addIncludePath(
            JPATH_ADMINISTRATOR . '/components/com_jgive/models',
            $prefix ?? 'JgiveModel'
        );
        
        return BaseDatabaseModel::getInstance($name, $prefix ?? 'JgiveModel', $options ?? []);
    }
}
