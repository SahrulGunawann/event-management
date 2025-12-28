<?php


namespace Google\Service\AppHub;

class DiscoveredWorkload extends \Google\Model
{
  
  public $name;
  protected $workloadPropertiesType = WorkloadProperties::class;
  protected $workloadPropertiesDataType = '';
  protected $workloadReferenceType = WorkloadReference::class;
  protected $workloadReferenceDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setWorkloadProperties(WorkloadProperties $workloadProperties)
  {
    $this->workloadProperties = $workloadProperties;
  }
  
  public function getWorkloadProperties()
  {
    return $this->workloadProperties;
  }
  
  public function setWorkloadReference(WorkloadReference $workloadReference)
  {
    $this->workloadReference = $workloadReference;
  }
  
  public function getWorkloadReference()
  {
    return $this->workloadReference;
  }
}


class_alias(DiscoveredWorkload::class, 'Google_Service_AppHub_DiscoveredWorkload');
