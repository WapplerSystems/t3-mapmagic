..  _start:

========
MapMagic
========

:Extension key:
    map_magic

:Package name:
    wapplersystems/mapmagic

:Version:
    |release|

:Language:
    en

:Author:
    Sven Wappler, WapplerSystems

:License:
    This document is published under the
    `Creative Commons BY 4.0 <https://creativecommons.org/licenses/by/4.0/>`__
    license.

:Rendered:
    |today|

----

Interactive maps for TYPO3 14: location maps with clusters and filters,
region maps coloured by data, routes with an elevation profile and floor
plans on your own image. Maps are created in the backend module
:guilabel:`Content > Maps` and placed on pages with the content element
"Map Magic". Address records of EXT:address can be used as a data source directly.

..  figure:: /Images/Locations.png
    :alt: Map of North Rhine-Westphalia with clustered location markers, a
          filter box for the location type and a legend

    Location map with clusters, a filter by type and a legend.

Live demo: https://v14.typo3-playground.wappler.systems/map-magic

----

..  card-grid::
    :columns: 1
    :columns-md: 2
    :gap: 4
    :class: pb-4
    :card-height: 100

    ..  card:: :ref:`Introduction <introduction>`

        Map types, data sources and what visitors can do with a map.

    ..  card:: :ref:`Installation <installation>`

        Composer, site set, storage folder — up and running in three steps.

    ..  card:: :ref:`For editors <editor>`

        Create a map in the backend module, edit it with the live preview,
        place the content element.

    ..  card:: :ref:`Map definitions <map-definitions>`

        Reference of the map file format: basemaps, layers, sources, icons,
        templates.

    ..  card:: :ref:`Configuration <configuration>`

        Storage folders, your own tile server, Content Security Policy.

..  toctree::
    :maxdepth: 2
    :titlesonly:
    :hidden:

    Introduction/Index
    Installation/Index
    Editor/Index
    MapDefinitions/Index
    Configuration/Index
