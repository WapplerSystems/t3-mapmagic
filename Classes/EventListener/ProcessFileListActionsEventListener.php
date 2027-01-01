<?php

declare(strict_types=1);

/*
 * This file is part of the "map_magic" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

namespace WapplerSystems\MapMagic\EventListener;

use TYPO3\CMS\Filelist\Event\ProcessFileListActionsEvent;
use WapplerSystems\MapMagic\Mvc\Persistence\MapPersistenceManager;

/**
 * Event listener to disable certain actions when checking for map.yaml files.
 * @internal
 */
class ProcessFileListActionsEventListener
{
    protected const DISABLED_ACTIONS = ['edit', 'view', 'replace', 'rename', 'download'];

    public function __invoke(ProcessFileListActionsEvent $event): void
    {
        if (!$event->isFile()) {
            return;
        }
        if (!str_ends_with($event->getResource()->getIdentifier(), MapPersistenceManager::MAP_DEFINITION_FILE_EXTENSION)) {
            return;
        }

        // Map definitions are edited in the map module only
        foreach (self::DISABLED_ACTIONS as $actionName) {
            $event->removeAction($actionName);
        }
    }
}
