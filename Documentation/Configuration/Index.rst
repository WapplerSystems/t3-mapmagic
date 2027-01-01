..  _configuration:

=============
Configuration
=============

..  _configuration-storage:

Where map definitions are stored
================================

The storage locations are defined in
:file:`EXT:map_magic/Configuration/Yaml/MapSetup.yaml`:

..  code-block:: yaml
    :caption: EXT:map_magic/Configuration/Yaml/MapSetup.yaml

    persistenceManager:
      allowedFileMounts:
        10: '1:/map_definitions/'
      allowedExtensionPaths:
        10: 'EXT:map_magic/Resources/Private/Maps/'
      allowSaveToExtensionPaths: false
      allowDeleteFromExtensionPaths: false

``allowedFileMounts``
    Folders in FAL storages where editors create and save maps. Editors
    additionally need a file mount with write access to the folder.

``allowedExtensionPaths``
    Folders in extensions whose maps are listed in the module. By default
    only the demo maps of MapMagic.

``allowSaveToExtensionPaths``, ``allowDeleteFromExtensionPaths``
    Whether maps in extension folders may be changed or deleted from the
    module. Keep both ``false`` on production systems: such files are part
    of your deployment.

To change these values, add your own YAML file to the TypoScript setting
``yamlConfigurations``. Files with a higher key override earlier ones:

..  code-block:: typoscript
    :caption: EXT:my_site/Configuration/Sets/MySite/setup.typoscript

    plugin.tx_mapmagic.settings.yamlConfigurations {
        20 = EXT:my_site/Configuration/Yaml/MapSetup.yaml
    }
    module.tx_mapmagic.settings.yamlConfigurations {
        20 = EXT:my_site/Configuration/Yaml/MapSetup.yaml
    }

..  code-block:: yaml
    :caption: EXT:my_site/Configuration/Yaml/MapSetup.yaml

    persistenceManager:
      allowedFileMounts:
        20: '2:/maps/'
      allowedExtensionPaths:
        10: null
        20: 'EXT:my_site/Resources/Private/Maps/'

Setting a key to ``null`` removes it — in this example the demo maps.

..  _configuration-tiles:

Tile server
===========

The ``osm`` and ``osm-de`` presets load tiles from the servers of the
OpenStreetMap community. These are donation-funded services whose
`tile usage policy <https://operations.osmfoundation.org/policies/tiles/>`__
forbids heavy use. For a website with noticeable traffic, point the presets
at your own tile server or a tile proxy:

..  code-block:: php
    :caption: config/system/additional.php

    $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['map_magic']['basemapPresets']['osm']['url']
        = 'https://tiles.example.org/{z}/{x}/{y}.png';

Every key of a preset can be overridden this way (``url``, ``label``,
``attribution``, ``maxZoom``, ``subdomains``). A new key below
``basemapPresets`` adds a preset, which maps can then use with
``preset: <key>``:

..  code-block:: php
    :caption: config/system/additional.php

    $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['map_magic']['basemapPresets']['topo'] = [
        'type' => 'xyz',
        'id' => 'topo',
        'label' => 'Topographic',
        'url' => 'https://tiles.example.org/topo/{z}/{x}/{y}.png',
        'attribution' => '&copy; OpenStreetMap contributors',
        'maxZoom' => 17,
    ];

All maps using the preset switch at once; the map definitions stay
unchanged.

..  _configuration-csp:

Content Security Policy
=======================

Map tiles are images from other hosts. Under a Content Security Policy —
always active in the TYPO3 backend, optional per site in the frontend —
the browser would block them. MapMagic therefore adds the hosts of all
basemap presets, including your own presets and overrides, to ``img-src``.

Tile servers written directly into a map definition (``type: xyz`` with a
``url``) are not known to this mechanism. Allow their host in the site's
:file:`config/sites/<site>/csp.yaml`:

..  code-block:: yaml
    :caption: config/sites/<site>/csp.yaml

    mutations:
      - mode: extend
        directive: img-src
        sources:
          - 'https://tiles.example.org'

The page needs no inline script: the map definition is passed as a data
attribute.

..  _configuration-templates:

Templates
=========

The frontend output is a single Fluid template. To change it, add your
own template path:

..  code-block:: typoscript

    plugin.tx_mapmagic.view.templateRootPaths.10 = EXT:my_site/Resources/Private/MapMagic/Templates/

Copy :file:`EXT:map_magic/Resources/Private/Frontend/Templates/MapFrontend/Render.html`
to :file:`MapFrontend/Render.html` below that path and keep the
element with the ``data-mapmagic`` attribute: the renderer looks for it.
