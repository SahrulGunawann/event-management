<?php


namespace Google\Service\VMwareEngine;

class NodeTypeConfig extends \Google\Model
{
  
  public $customCoreCount;
  
  public $nodeCount;

  
  public function setCustomCoreCount($customCoreCount)
  {
    $this->customCoreCount = $customCoreCount;
  }
  
  public function getCustomCoreCount()
  {
    return $this->customCoreCount;
  }
  
  public function setNodeCount($nodeCount)
  {
    $this->nodeCount = $nodeCount;
  }
  
  public function getNodeCount()
  {
    return $this->nodeCount;
  }
}


class_alias(NodeTypeConfig::class, 'Google_Service_VMwareEngine_NodeTypeConfig');
