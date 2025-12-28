<?php


namespace Google\Service\Container;

class ListNodePoolsResponse extends \Google\Collection
{
  protected $collection_key = 'nodePools';
  protected $nodePoolsType = NodePool::class;
  protected $nodePoolsDataType = 'array';

  
  public function setNodePools($nodePools)
  {
    $this->nodePools = $nodePools;
  }
  
  public function getNodePools()
  {
    return $this->nodePools;
  }
}


class_alias(ListNodePoolsResponse::class, 'Google_Service_Container_ListNodePoolsResponse');
