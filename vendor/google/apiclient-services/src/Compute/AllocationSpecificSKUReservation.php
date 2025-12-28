<?php


namespace Google\Service\Compute;

class AllocationSpecificSKUReservation extends \Google\Model
{
  
  public $assuredCount;
  
  public $count;
  
  public $inUseCount;
  protected $instancePropertiesType = AllocationSpecificSKUAllocationReservedInstanceProperties::class;
  protected $instancePropertiesDataType = '';
  
  public $sourceInstanceTemplate;

  
  public function setAssuredCount($assuredCount)
  {
    $this->assuredCount = $assuredCount;
  }
  
  public function getAssuredCount()
  {
    return $this->assuredCount;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setInUseCount($inUseCount)
  {
    $this->inUseCount = $inUseCount;
  }
  
  public function getInUseCount()
  {
    return $this->inUseCount;
  }
  
  public function setInstanceProperties(AllocationSpecificSKUAllocationReservedInstanceProperties $instanceProperties)
  {
    $this->instanceProperties = $instanceProperties;
  }
  
  public function getInstanceProperties()
  {
    return $this->instanceProperties;
  }
  
  public function setSourceInstanceTemplate($sourceInstanceTemplate)
  {
    $this->sourceInstanceTemplate = $sourceInstanceTemplate;
  }
  
  public function getSourceInstanceTemplate()
  {
    return $this->sourceInstanceTemplate;
  }
}


class_alias(AllocationSpecificSKUReservation::class, 'Google_Service_Compute_AllocationSpecificSKUReservation');
