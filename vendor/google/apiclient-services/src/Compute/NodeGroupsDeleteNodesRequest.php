<?php


namespace Google\Service\Compute;

class NodeGroupsDeleteNodesRequest extends \Google\Collection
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


class_alias(NodeGroupsDeleteNodesRequest::class, 'Google_Service_Compute_NodeGroupsDeleteNodesRequest');
