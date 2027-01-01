..  _introduction:

============
Introduction
============

MapMagic renders maps with `Leaflet <https://leafletjs.com/>`__. Each map is
described in a YAML file, a *map definition*. Editors create and change these
files in a backend module with a live preview; the content element "Map Magic"
shows one of them on a page.

..  _introduction-map-types:

Map types
=========

Location map
    Points as markers — branches, partners, points of interest. Markers can
    be grouped into clusters, get an icon per category, and visitors can
    filter them by a property. See the figure on the :ref:`start page <start>`.

Region map
    Areas filled by a property: sales regions, districts, delivery zones.
    Colours come from fixed categories or from numeric ranges, with a legend.

    ..  figure:: /Images/Regions.png
        :alt: Map of Germany with five coloured sales regions and a legend

        Region map with colours per category.

Route map
    A track from a GPX or GeoJSON file, with start and end markers,
    waypoints and an optional elevation profile below the map.

    ..  figure:: /Images/Route.png
        :alt: Circular route through Aachen with start marker, waypoints and
              an elevation profile showing length, ascent and descent

        Route with waypoints and elevation profile.

Floor plan
    Your own image (SVG, PNG, JPEG) instead of a geographic map: exhibition
    halls, campus plans, event grounds. Positions are pixel coordinates on
    the image.

    ..  figure:: /Images/FloorPlan.png
        :alt: Floor plan of an exhibition hall with stands coloured by theme
              and markers for entrances, service and catering

        Floor plan with areas coloured by theme and service markers.

A map can combine several layers, for example regions with markers on top.

..  _introduction-sources:

Data sources
============

*   GeoJSON files (points, lines, polygons)
*   GPX files (tracks and waypoints)
*   GeoJSON or GPX written directly into the map definition
*   Address records of EXT:address, filtered by storage folder and category

Files can be referenced as :file:`EXT:` paths, FAL files or absolute URLs.

..  _introduction-visitors:

For visitors
============

*   Zoom, pan and fullscreen; the mouse wheel only zooms while
    :kbd:`Ctrl` (:kbd:`Cmd` on macOS) is held, so the page keeps scrolling
*   Layer switcher for several basemaps and overlays
*   Tooltips on hover and popups on click
*   Filter boxes and legends
*   No inline JavaScript in the page: the map definition is passed as a data
    attribute
