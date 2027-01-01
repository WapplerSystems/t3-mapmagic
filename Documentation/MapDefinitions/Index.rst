..  _map-definitions:

===============
Map definitions
===============

Every map is a YAML file ending in :file:`.map.yaml`. The backend module
writes these files; you can also write them by hand, keep them in version
control or ship them with a site package.

The format is the one the JavaScript renderer reads (format version 1), plus
a file header and a few TYPO3 conveniences that the server resolves before
the map reaches the browser.

..  _map-definitions-conventions:

Conventions
===========

*   Positions are always ``[x, y]``. On geographic maps that is
    ``[longitude, latitude]`` — the GeoJSON order, so positions can be copied
    from and into GeoJSON unchanged. On image maps it is ``[x, y]`` in image
    pixels, with the origin in the top-left corner.
*   Colours are CSS colour strings: ``'#c0392b'``, ``'rgb(…)'``,
    ``tomato``.
*   Every optional option has a default; leave it out instead of writing the
    default.

..  _map-definitions-example:

Example
=======

..  code-block:: yaml
    :caption: fileadmin/map_definitions/branches.map.yaml

    type: MapMagic
    identifier: branches
    label: 'Our branches'
    height: 480px
    basemaps:
      - preset: osm
    controls:
      fullscreen: true
      scale: true
    layers:
      - type: markers
        id: branches
        label: Branches
        source:
          type: geojson
          url: 'fileadmin/maps/branches.geojson'
        cluster: true
        iconBy:
          property: kind
          values:
            Shop: { type: pin, color: '#c0392b', glyph: S }
            Service: { type: pin, color: '#2a81cb', glyph: V }
        legend: true
        filter:
          property: kind
        tooltip: '{name}'
        popup: '<strong>{name}</strong><br>{street}<br>{city}'

The extension ships one example per map type in
:file:`EXT:map_magic/Resources/Private/Maps/`.

..  _map-definitions-header:

File header and map options
===========================

..  confval:: type
    :name: map-type
    :type: string
    :required: true

    Always ``MapMagic``.

..  confval:: identifier
    :name: map-identifier
    :type: string
    :required: true

    Unique name of the map.

..  confval:: label
    :name: map-label
    :type: string

    Name shown in the backend.

..  confval:: kind
    :name: map-kind
    :type: string
    :default: geo

    ``geo`` for a geographic map with tiles, ``image`` for a floor plan on
    a single image with pixel coordinates.

..  confval:: height
    :name: map-height
    :type: string
    :default: 500px

    CSS height of the map on the page.

..  confval:: view
    :name: map-view
    :type: object

    Initial view. Without ``center``, the map fits all visible layers.

    ``center``
        Start position.
    ``zoom``
        Start zoom, only together with ``center``. Default ``13`` on geo
        maps, ``0`` on image maps.
    ``minZoom``, ``maxZoom``
        Zoom limits.
    ``padding``
        Margin in pixels when fitting the map to its layers. Default ``20``.

..  confval:: controls
    :name: map-controls
    :type: object

    ``zoom``
        Zoom buttons. Default ``true``.
    ``layers``
        Layer switcher: ``true``, ``false`` or ``auto`` (default: shown when
        there is more than one basemap or a listed overlay).
    ``scale``
        Scale bar. Default ``false``; ignored on image maps.
    ``fullscreen``
        Fullscreen button. Default ``false``.
    ``legend``
        Legends of the layers that define one. Default ``true``.

..  confval:: interaction
    :name: map-interaction
    :type: object

    ``scrollWheelZoom``
        ``ctrl`` (default): the page keeps scrolling, the map zooms only
        while :kbd:`Ctrl` / :kbd:`Cmd` is held. ``always`` or ``never``.
    ``dragging``
        Move the map by dragging. Default ``true``.

..  _map-definitions-basemaps:

Basemaps
========

``basemaps`` is a list of backgrounds, of which one is visible at a time. A
geo map needs at least one tile basemap, an image map exactly one image.

Preset
    The shortest form. Available presets: ``osm`` (OpenStreetMap),
    ``osm-de`` (OpenStreetMap Germany) and ``carto-light`` (light map by
    CARTO). Other options given next to ``preset`` override the preset.

    ..  code-block:: yaml

        basemaps:
          - preset: osm
          - preset: carto-light

    See :ref:`configuration-tiles` to point the presets at your own tile
    server.

Tiles (``type: xyz``)
    ``id``, ``label``, ``url`` (tile URL template with ``{z}``, ``{x}``,
    ``{y}``), ``attribution`` (HTML), ``maxZoom`` (default ``19``),
    ``subdomains`` (e.g. ``abc`` for ``{s}``).

Image (``type: image``)
    ``id``, ``label``, ``url``, ``width`` and ``height`` — the natural size
    of the image in pixels, which defines the coordinate space. Keep width
    and height when exchanging the image, otherwise drawn objects move.

    ..  code-block:: yaml

        kind: image
        basemaps:
          - type: image
            id: hall
            url: 'fileadmin/maps/hall-a.svg'
            width: 1200
            height: 800

..  _map-definitions-layers:

Layers
======

``layers`` is a list of overlays, drawn in the given order. All layer types
share these options:

``id``
    Technical name, unique within the map.
``label``
    Name in the layer switcher and the legend.
``source``
    Where the data comes from, see :ref:`map-definitions-sources`.
``visible``
    Shown at start. Default ``true``.
``listed``
    Shown in the layer switcher. Default ``true``.
``tooltip``, ``popup``
    Text on hover and on click, see :ref:`map-definitions-templates`.
``attribution``
    Credit for the data (HTML).

..  _map-definitions-markers:

Markers (``type: markers``)
---------------------------

Point features as markers; other geometries are ignored.

``icon``
    Default icon, see :ref:`map-definitions-icons`. Default: a blue pin.
``iconBy``
    Icon per value of a property: ``property`` and ``values`` (value →
    icon, optionally with ``label`` for the legend). For list values such as
    categories, the first entry with an icon wins.
``cluster``
    Group nearby markers: ``true``, or ``radius`` (pixels, default ``60``)
    and ``disableAtZoom`` (no grouping from this zoom level on).
``filter``
    A box with one checkbox per value of ``property``. ``label`` is the
    heading; ``options`` (``value``, ``label``) fixes the list and its order,
    otherwise the values found in the data are offered alphabetically.
``legend``
    Show the icons of ``iconBy`` in the legend: ``true`` or ``title``.

..  _map-definitions-areas:

Areas (``type: areas``)
-----------------------

Polygon features as filled areas.

``style``
    Line and fill, see :ref:`map-definitions-style`. Default: blue outline,
    fill opacity ``0.3``.
``hoverStyle``
    Merged over the style while the pointer is on an area. Default: a wider
    outline. ``false`` switches it off.
``colorBy``
    Fill colour from a property, in one of two modes:

    ..  code-block:: yaml

        colorBy:
          property: region
          mode: categories
          categories:
            - { value: North, color: '#1f77b4' }
            - { value: South, color: '#d62728', label: 'South region' }
          fallback: '#cccccc'

    ..  code-block:: yaml

        colorBy:
          property: population
          mode: ranges
          ranges:
            - { max: 10000, color: '#fee5d9' }
            - { min: 10000, max: 100000, color: '#fb6a4a' }
            - { min: 100000, color: '#a50f15' }

    In ranges, ``min`` is inclusive and ``max`` exclusive; the first match
    wins.
``legend``
    Legend for ``colorBy``. Default ``true`` when ``colorBy`` is set.

..  _map-definitions-route:

Route (``type: route``)
-----------------------

Line features, e.g. a GPX track.

``style``
    Default: red line, width ``4``.
``startIcon``, ``endIcon``
    Markers at the first and last point. Defaults: green and red pin;
    ``false`` hides them.
``waypoints``
    Point features of the source (GPX waypoints) as markers: ``true``
    (default, small grey pin), ``false``, or an ``icon``.
``elevationProfile``
    Profile below the map with length, ascent and descent. Default
    ``false``. Needs an elevation for every point (GPX with ``<ele>``).

..  _map-definitions-style:

Line and fill style
-------------------

``color``, ``weight`` (line width in pixels), ``opacity``, ``fillColor``,
``fillOpacity`` (``0``–``1``), ``dashArray`` (SVG dash pattern, e.g.
``'6 4'``).

..  _map-definitions-sources:

Sources
=======

GeoJSON
    ``type: geojson`` with ``url``, or with ``data`` containing a
    FeatureCollection.

GPX
    ``type: gpx`` with ``url``, or with ``data`` containing the GPX document
    as text.

Addresses of EXT:address
    ``type: addresses``. ``pids`` lists the storage folders (required),
    ``categories`` optionally limits to addresses with at least one of the
    given categories. Addresses without coordinates are skipped.

    ..  code-block:: yaml

        source:
          type: addresses
          pids: [12, 13]
          categories: [4]

    Properties available in tooltips, popups, ``iconBy`` and ``filter``:
    ``uid``, ``name``, ``title``, ``address``, ``zip``, ``city``,
    ``country``, ``email``, ``telephone``, ``website``, ``markerColor``,
    ``categories`` (titles) and ``categoryUids``.

File references
    ``url`` of sources, image basemaps and image icons accepts:

    *   ``EXT:my_site/Resources/Public/Maps/data.geojson``
    *   ``fileadmin/maps/data.geojson`` (relative to the web root)
    *   ``1:/maps/data.geojson`` (FAL storage and path)
    *   ``t3://file?uid=12``
    *   ``https://…``, ``/…`` and ``data:`` URLs, unchanged

A layer whose source cannot be loaded is left out and logged; the rest of
the map is shown.

..  _map-definitions-icons:

Icons
=====

Pin (``type: pin``)
    Built-in SVG pin: ``color`` (default ``'#2a81cb'``), ``glyph`` (up to two
    characters in the pin head), ``size`` (height in pixels, default
    ``41``).

Image (``type: image``)
    ``url``, ``size`` (``[width, height]`` in pixels) and ``anchor`` (the
    point of the image that sits on the position; default: bottom centre).

..  _map-definitions-templates:

Tooltips and popups
===================

``tooltip`` and ``popup`` are HTML snippets with placeholders:

*   ``{name}`` is replaced with the property ``name`` of the feature;
    ``{address.city}`` reads nested values.
*   Property values are always HTML-escaped. The template itself may
    contain HTML, because it is written by an editor.
*   Missing values become empty; lists are joined with ``, ``.
*   ``{{`` and ``}}`` produce literal braces.

..  code-block:: yaml

    popup: '<strong>{name}</strong><br>{zip} {city}<br><a href="mailto:{email}">{email}</a>'
