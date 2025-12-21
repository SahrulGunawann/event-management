<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2NodePool extends \Google\Collection
{
  protected $collection_key = 'nodes';
  
  public $name;
  protected $nodesType = GoogleCloudSecuritycenterV2Node::class;
  protected $nodesDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
}


class_alias(GoogleCloudSecuritycenterV2NodePool::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2NodePool');
