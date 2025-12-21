<?php


namespace Google\Service\CloudHealthcare;

class StreamConfig extends \Google\Collection
{
  protected $collection_key = 'resourceTypes';
  protected $bigqueryDestinationType = GoogleCloudHealthcareV1FhirBigQueryDestination::class;
  protected $bigqueryDestinationDataType = '';
  protected $deidentifiedStoreDestinationType = DeidentifiedStoreDestination::class;
  protected $deidentifiedStoreDestinationDataType = '';
  
  public $resourceTypes;

  
  public function setBigqueryDestination(GoogleCloudHealthcareV1FhirBigQueryDestination $bigqueryDestination)
  {
    $this->bigqueryDestination = $bigqueryDestination;
  }
  
  public function getBigqueryDestination()
  {
    return $this->bigqueryDestination;
  }
  
  public function setDeidentifiedStoreDestination(DeidentifiedStoreDestination $deidentifiedStoreDestination)
  {
    $this->deidentifiedStoreDestination = $deidentifiedStoreDestination;
  }
  
  public function getDeidentifiedStoreDestination()
  {
    return $this->deidentifiedStoreDestination;
  }
  
  public function setResourceTypes($resourceTypes)
  {
    $this->resourceTypes = $resourceTypes;
  }
  
  public function getResourceTypes()
  {
    return $this->resourceTypes;
  }
}


class_alias(StreamConfig::class, 'Google_Service_CloudHealthcare_StreamConfig');
