<?php


namespace Google\Service\AnalyticsHub;

class DestinationDataset extends \Google\Collection
{
  protected $collection_key = 'replicaLocations';
  protected $datasetReferenceType = DestinationDatasetReference::class;
  protected $datasetReferenceDataType = '';
  
  public $description;
  
  public $friendlyName;
  
  public $labels;
  
  public $location;
  
  public $replicaLocations;

  
  public function setDatasetReference(DestinationDatasetReference $datasetReference)
  {
    $this->datasetReference = $datasetReference;
  }
  
  public function getDatasetReference()
  {
    return $this->datasetReference;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFriendlyName($friendlyName)
  {
    $this->friendlyName = $friendlyName;
  }
  
  public function getFriendlyName()
  {
    return $this->friendlyName;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setReplicaLocations($replicaLocations)
  {
    $this->replicaLocations = $replicaLocations;
  }
  
  public function getReplicaLocations()
  {
    return $this->replicaLocations;
  }
}


class_alias(DestinationDataset::class, 'Google_Service_AnalyticsHub_DestinationDataset');
