<?php


namespace Google\Service\Compute;

class NodeGroupsSimulateMaintenanceEventRequest extends \Google\Collection
{
  protected $collection_key = 'nodes';
  
  public $nodes;

  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
}


class_alias(NodeGroupsSimulateMaintenanceEventRequest::class, 'Google_Service_Compute_NodeGroupsSimulateMaintenanceEventRequest');
