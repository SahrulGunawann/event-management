<?php


namespace Google\Service\Compute;

class NodeGroupsPerformMaintenanceRequest extends \Google\Collection
{
  protected $collection_key = 'nodes';
  
  public $nodes;
  
  public $startTime;

  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(NodeGroupsPerformMaintenanceRequest::class, 'Google_Service_Compute_NodeGroupsPerformMaintenanceRequest');
