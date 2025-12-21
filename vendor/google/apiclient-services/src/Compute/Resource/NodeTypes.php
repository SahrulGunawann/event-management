<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\NodeType;
use Google\Service\Compute\NodeTypeAggregatedList;
use Google\Service\Compute\NodeTypeList;


class NodeTypes extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], NodeTypeAggregatedList::class);
  }
  
  public function get($project, $zone, $nodeType, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'nodeType' => $nodeType];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], NodeType::class);
  }
  
  public function listNodeTypes($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], NodeTypeList::class);
  }
}


class_alias(NodeTypes::class, 'Google_Service_Compute_Resource_NodeTypes');
