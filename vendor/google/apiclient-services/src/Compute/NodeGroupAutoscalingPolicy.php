<?php


namespace Google\Service\Compute;

class NodeGroupAutoscalingPolicy extends \Google\Model
{
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_OFF = 'OFF';
  
  public const MODE_ON = 'ON';
  
  public const MODE_ONLY_SCALE_OUT = 'ONLY_SCALE_OUT';
  
  public $maxNodes;
  
  public $minNodes;
  
  public $mode;

  
  public function setMaxNodes($maxNodes)
  {
    $this->maxNodes = $maxNodes;
  }
  
  public function getMaxNodes()
  {
    return $this->maxNodes;
  }
  
  public function setMinNodes($minNodes)
  {
    $this->minNodes = $minNodes;
  }
  
  public function getMinNodes()
  {
    return $this->minNodes;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(NodeGroupAutoscalingPolicy::class, 'Google_Service_Compute_NodeGroupAutoscalingPolicy');
