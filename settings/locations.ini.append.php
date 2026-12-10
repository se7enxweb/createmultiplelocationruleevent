<?php /*

# Here you can define new locations (parent node IDs) for content classes (content class ID as array key).
# LocationsArray[2]=44;102;19;145 - add 4 additional locations for published articles where parent node id is 44, 102, 19 and 145.
# Note: parent class must have is_container flag set to true.

[LocationsSettings]
# enabled (default): the locations are added when the first version is published only; disabled: on every publish
OnFirstVersionOnly=enabled
# enabled: the location is the publishing user's own node instead of LocationsArray (disabled by default)
AssignCurrentUserNodeLocation=disabled
# with AssignCurrentUserNodeLocation: the first node under the user's node of a class in AssignCurrentUserNodeSubNodeClassList
AssignCurrentUserNodeSubNodeByClass=disabled
AssignCurrentUserNodeSubNodeClassList[]
AssignCurrentUserNodeSubNodeClassList[]=category
# chaines
LocationsArray[42]=7317;7319;7321;7324
# themes
LocationsArray[48]=7318;7320;7323;7325

*/ ?>
