<?php


namespace Google\Service\Compute;

class InstanceGroupManagerVersion extends \Google\Model
{
  
  public $instanceTemplate;
  
  public $name;
  protected $targetSizeType = FixedOrPercent::class;
  protected $targetSizeDataType = '';

  
  public function setInstanceTemplate($instanceTemplate)
  {
    $this->instanceTemplate = $instanceTemplate;
  }
  
  public function getInstanceTemplate()
  {
    return $this->instanceTemplate;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTargetSize(FixedOrPercent $targetSize)
  {
    $this->targetSize = $targetSize;
  }
  
  public function getTargetSize()
  {
    return $this->targetSize;
  }
}


class_alias(InstanceGroupManagerVersion::class, 'Google_Service_Compute_InstanceGroupManagerVersion');
