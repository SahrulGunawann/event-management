<?php


namespace Google\Service\CloudRun;

class DomainMappingStatus extends \Google\Collection
{
  protected $collection_key = 'resourceRecords';
  protected $conditionsType = GoogleCloudRunV1Condition::class;
  protected $conditionsDataType = 'array';
  
  public $mappedRouteName;
  
  public $observedGeneration;
  protected $resourceRecordsType = ResourceRecord::class;
  protected $resourceRecordsDataType = 'array';
  
  public $url;

  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setMappedRouteName($mappedRouteName)
  {
    $this->mappedRouteName = $mappedRouteName;
  }
  
  public function getMappedRouteName()
  {
    return $this->mappedRouteName;
  }
  
  public function setObservedGeneration($observedGeneration)
  {
    $this->observedGeneration = $observedGeneration;
  }
  
  public function getObservedGeneration()
  {
    return $this->observedGeneration;
  }
  
  public function setResourceRecords($resourceRecords)
  {
    $this->resourceRecords = $resourceRecords;
  }
  
  public function getResourceRecords()
  {
    return $this->resourceRecords;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(DomainMappingStatus::class, 'Google_Service_CloudRun_DomainMappingStatus');
