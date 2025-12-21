<?php


namespace Google\Service\Container;

class NodeDrainConfig extends \Google\Model
{
  
  public $respectPdbDuringNodePoolDeletion;

  
  public function setRespectPdbDuringNodePoolDeletion($respectPdbDuringNodePoolDeletion)
  {
    $this->respectPdbDuringNodePoolDeletion = $respectPdbDuringNodePoolDeletion;
  }
  
  public function getRespectPdbDuringNodePoolDeletion()
  {
    return $this->respectPdbDuringNodePoolDeletion;
  }
}


class_alias(NodeDrainConfig::class, 'Google_Service_Container_NodeDrainConfig');
