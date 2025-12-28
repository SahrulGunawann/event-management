<?php


namespace Google\Service\Compute;

class FutureReservationSpecificSKUProperties extends \Google\Model
{
  protected $instancePropertiesType = AllocationSpecificSKUAllocationReservedInstanceProperties::class;
  protected $instancePropertiesDataType = '';
  
  public $sourceInstanceTemplate;
  
  public $totalCount;

  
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
  
  public function setTotalCount($totalCount)
  {
    $this->totalCount = $totalCount;
  }
  
  public function getTotalCount()
  {
    return $this->totalCount;
  }
}


class_alias(FutureReservationSpecificSKUProperties::class, 'Google_Service_Compute_FutureReservationSpecificSKUProperties');
