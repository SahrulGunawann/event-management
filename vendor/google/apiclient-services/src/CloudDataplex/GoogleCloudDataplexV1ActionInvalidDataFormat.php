<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ActionInvalidDataFormat extends \Google\Collection
{
  protected $collection_key = 'sampledDataLocations';
  
  public $expectedFormat;
  
  public $newFormat;
  
  public $sampledDataLocations;

  
  public function setExpectedFormat($expectedFormat)
  {
    $this->expectedFormat = $expectedFormat;
  }
  
  public function getExpectedFormat()
  {
    return $this->expectedFormat;
  }
  
  public function setNewFormat($newFormat)
  {
    $this->newFormat = $newFormat;
  }
  
  public function getNewFormat()
  {
    return $this->newFormat;
  }
  
  public function setSampledDataLocations($sampledDataLocations)
  {
    $this->sampledDataLocations = $sampledDataLocations;
  }
  
  public function getSampledDataLocations()
  {
    return $this->sampledDataLocations;
  }
}


class_alias(GoogleCloudDataplexV1ActionInvalidDataFormat::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ActionInvalidDataFormat');
