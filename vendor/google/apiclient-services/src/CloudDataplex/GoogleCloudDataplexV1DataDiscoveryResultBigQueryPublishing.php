<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataDiscoveryResultBigQueryPublishing extends \Google\Model
{
  
  public $dataset;
  
  public $location;

  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(GoogleCloudDataplexV1DataDiscoveryResultBigQueryPublishing::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataDiscoveryResultBigQueryPublishing');
