..  _editor:

===========
For editors
===========

..  _editor-module:

The module "Maps"
=================

All maps are managed in :guilabel:`Content > Maps`. The list shows every map
you have access to, the folder it is stored in and how many content elements
use it. From the list you can:

Create a map
    :guilabel:`New map` asks for a name, a folder and a map type. The type
    only decides what the new map starts with:

    *   :guilabel:`Locations` — markers from a GeoJSON file,
    *   :guilabel:`Regions` — areas coloured by a property,
    *   :guilabel:`Route` — a GPX track with elevation profile,
    *   :guilabel:`Floor plan` — an image as background,
    *   :guilabel:`Empty map` — only a basemap.

Duplicate a map
    Creates a copy in a folder of your choice. This is also how you start
    from one of the demo maps shipped with the extension: they are
    read-only, the copy is yours.

Delete a map
    If content elements still use the map, the module tells you how many
    before deleting. Those elements show nothing afterwards.

..  _editor-editing:

Editing a map
=============

The editor shows the map as visitors will see it, next to the list of its
parts:

*   the map itself (name, height, start view, controls),
*   the backgrounds (tile sources or the image of a floor plan),
*   the layers, in drawing order — later layers are drawn on top.

Select a part to change its properties in the panel on the right. The
properties are grouped into tabs such as :guilabel:`General`,
:guilabel:`Data`, :guilabel:`Appearance`, :guilabel:`Texts` and
:guilabel:`Filter`. Every change appears in the preview immediately.

Drawing
    Markers, areas and lines can be drawn directly on the map. Click an
    object afterwards to edit its properties, e.g. the name shown in the
    tooltip.

Start view
    Without a start position the map fits all visible layers.
    :guilabel:`Use current view` takes over the position and zoom of the
    preview.

Texts
    Tooltips and popups may contain HTML. ``{name}`` inserts the property
    ``name`` of the object; see :ref:`map-definitions-templates`.

YAML
    The YAML view shows the complete map definition and accepts changes to
    it (:guilabel:`Apply YAML`). Use it for options the form does not offer.

:guilabel:`Save` writes the map file. Pages that show the map are updated on
the next request; their cache is cleared automatically. Undo and redo work
until you leave the editor.

If a layer cannot be loaded — a missing file, EXT:address not installed —
the preview names it. Visitors see the map without that layer.

..  _editor-content-element:

Placing a map on a page
=======================

#.  Add the content element :guilabel:`Map Magic`.
#.  On the tab :guilabel:`Plugin`, choose the map in
    :guilabel:`Map definition`.
#.  Save. The page module shows a preview of the map.

The same map can be used on any number of pages. Changes to the map apply
everywhere.
