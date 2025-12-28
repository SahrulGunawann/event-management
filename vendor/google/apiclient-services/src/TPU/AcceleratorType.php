<?php


namespace Google\Service\TPU;

class AcceleratorType extends \Google\Collection
{
  protected $collection_key = 'acceleratorConfigs';
  protected $acceleratorConfigsType = AcceleratorConfig::class;
  protected $acceleratorConfigsDataType = 'array';
  
  public $name;
  
  public $type;

  
  public function setAcceleratorConfigs($acceleratorConfigs)
  {
    $this->acceleratorConfigs = $acceleratorConfigs;
  }
  
  public function getAcceleratorConfigs()
  {
    return $this->acceleratorConfigs;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(AcceleratorType::class, 'Google_Service_TPU_AcceleratorType');
