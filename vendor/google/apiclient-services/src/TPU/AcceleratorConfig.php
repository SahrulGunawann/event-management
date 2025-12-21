<?php


namespace Google\Service\TPU;

class AcceleratorConfig extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_V2 = 'V2';
  
  public const TYPE_V3 = 'V3';
  
  public const TYPE_V4 = 'V4';
  
  public const TYPE_V5LITE_POD = 'V5LITE_POD';
  
  public const TYPE_V5P = 'V5P';
  
  public const TYPE_V6E = 'V6E';
  
  public $topology;
  
  public $type;

  
  public function setTopology($topology)
  {
    $this->topology = $topology;
  }
  
  public function getTopology()
  {
    return $this->topology;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(AcceleratorConfig::class, 'Google_Service_TPU_AcceleratorConfig');
