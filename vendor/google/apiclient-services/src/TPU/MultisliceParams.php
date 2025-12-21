<?php


namespace Google\Service\TPU;

class MultisliceParams extends \Google\Model
{
  
  public $nodeCount;
  
  public $nodeIdPrefix;

  
  public function setNodeCount($nodeCount)
  {
    $this->nodeCount = $nodeCount;
  }
  
  public function getNodeCount()
  {
    return $this->nodeCount;
  }
  
  public function setNodeIdPrefix($nodeIdPrefix)
  {
    $this->nodeIdPrefix = $nodeIdPrefix;
  }
  
  public function getNodeIdPrefix()
  {
    return $this->nodeIdPrefix;
  }
}


class_alias(MultisliceParams::class, 'Google_Service_TPU_MultisliceParams');
