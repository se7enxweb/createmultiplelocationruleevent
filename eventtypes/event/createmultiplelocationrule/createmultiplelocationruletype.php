<?php
/*

Jean-Luc NGUYEN
Avril 2009
Noven.fr

Maintained by 7x for Exponential: PHP 8 constructor, the publish trigger before and after, and the settings of
locations.ini (AssignCurrentUserNodeLocation, AssignCurrentUserNodeSubNodeByClass, OnFirstVersionOnly).

*/

class CreateMultipleLocationRuleType extends eZWorkflowEventType
{
    const WORKFLOW_TYPE_STRING = "createmultiplelocationrule";

    function __construct()
    {
        parent::__construct( CreateMultipleLocationRuleType::WORKFLOW_TYPE_STRING, ezpI18n::tr( 'kernel/workflow/event', 'Create Multiple Location Rule' ) );
        $this->setTriggerTypes( array( 'content' => array( 'publish' => array( 'before', 'after' ) ) ) );
    }

    function execute( $process, $event )
    {
        $parameters = $process->attribute( 'parameter_list' );
        $object = eZContentObject::fetch( $parameters['object_id'] );
        if ( !is_object( $object ) )
            return eZWorkflowType::STATUS_ACCEPTED;
        $classID = $object->attribute( 'contentclass_id' );

        $ini = eZINI::instance( 'locations.ini' );
        $nodeIDArray = $ini->hasVariable( 'LocationsSettings', 'LocationsArray' ) ? (array)$ini->variable( 'LocationsSettings', 'LocationsArray' ) : array();
        if ( !isset( $nodeIDArray[$classID] ) )
            return eZWorkflowType::STATUS_ACCEPTED;
        $firstVersionOnly = !$ini->hasVariable( 'LocationsSettings', 'OnFirstVersionOnly' ) || $ini->variable( 'LocationsSettings', 'OnFirstVersionOnly' ) !== 'disabled';
        if ( $firstVersionOnly && $object->attribute( 'current_version' ) != 1 )
            return eZWorkflowType::STATUS_ACCEPTED;

        $nodeIDList = explode( ';', $nodeIDArray[$classID] );
        if ( $ini->hasVariable( 'LocationsSettings', 'AssignCurrentUserNodeLocation' ) && $ini->variable( 'LocationsSettings', 'AssignCurrentUserNodeLocation' ) === 'enabled' )
        {
            // the location is the publishing user's own node, or the first node of a class under it
            $userObject = eZUser::currentUser()->contentObject();
            $userNode = $userObject ? $userObject->mainNode() : null;
            $nodeIDList = $userNode ? array( $userNode->attribute( 'node_id' ) ) : array();
            if ( $userNode && $ini->hasVariable( 'LocationsSettings', 'AssignCurrentUserNodeSubNodeByClass' ) && $ini->variable( 'LocationsSettings', 'AssignCurrentUserNodeSubNodeByClass' ) === 'enabled' )
            {
                $classes = $ini->hasVariable( 'LocationsSettings', 'AssignCurrentUserNodeSubNodeClassList' ) ? (array)$ini->variable( 'LocationsSettings', 'AssignCurrentUserNodeSubNodeClassList' ) : array( 'category' );
                $sub = eZContentObjectTreeNode::subTreeByNodeID( array( 'Limit' => 1, 'ClassFilterType' => 'include', 'ClassFilterArray' => $classes ), $userNode->attribute( 'node_id' ) );
                $nodeIDList = ( is_array( $sub ) && isset( $sub[0] ) ) ? array( $sub[0]->attribute( 'node_id' ) ) : array();
            }
        }

        $db = eZDB::instance();
        $db->begin();
        foreach ( $nodeIDList as $nodeID )
        {
            $parentNode = eZContentObjectTreeNode::fetch( (int)$nodeID );
            if ( !is_object( $parentNode ) )
                continue;
            $parentClass = $parentNode->attribute( 'object' )->attribute( 'content_class' );
            if ( $parentClass && $parentClass->attribute( 'is_container' ) )
                $object->addLocation( (int)$nodeID, true );
        }
        $db->commit();

        return eZWorkflowType::STATUS_ACCEPTED;
    }
}

eZWorkflowEventType::registerEventType( CreateMultipleLocationRuleType::WORKFLOW_TYPE_STRING, 'CreateMultipleLocationRuleType' );
?>
