<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ReadPoolConfig extends \Google\Model
{
  
  public $nodeCount;

  
  public function setNodeCount($nodeCount)
  {
    $this->nodeCount = $nodeCount;
  }
  
  public function getNodeCount()
  {
    return $this->nodeCount;
  }
}


class_alias(ReadPoolConfig::class, 'Google_Service_CloudAlloyDBAdmin_ReadPoolConfig');
