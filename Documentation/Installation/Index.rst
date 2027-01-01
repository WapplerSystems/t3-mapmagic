..  _installation:

============
Installation
============

..  rst-class:: bignums

#.  Install the package

    ..  code-block:: bash

        composer require wapplersystems/mapmagic

    MapMagic needs TYPO3 14.3 or later. For maps of address records, also
    install EXT:address:

    ..  code-block:: bash

        composer require wapplersystems/address

#.  Add the site set

    In :guilabel:`Site Management > Sites`, add the set
    :guilabel:`MapMagic` (``wapplersystems/mapmagic``) to the site, or add it
    to :file:`config/sites/<site>/config.yaml`:

    ..  code-block:: yaml
        :caption: config/sites/<site>/config.yaml

        dependencies:
          - wapplersystems/mapmagic

#.  Give editors access

    Editors need:

    *   access to the module :guilabel:`Content > Maps`,
    *   the content element :guilabel:`Map Magic` (``mapmagic_map``) in
        :guilabel:`Access Lists > Page content type`,
    *   a file mount with write access to the folder for map definitions,
        by default :file:`fileadmin/map_definitions/` (see
        :ref:`configuration-storage`).

    Create the folder :file:`fileadmin/map_definitions/` if it does not
    exist yet.

MapMagic adds no database tables: map definitions are files.

The extension ships four read-only demo maps. They appear in the module
right away and are a good starting point: duplicate one and change the copy.
