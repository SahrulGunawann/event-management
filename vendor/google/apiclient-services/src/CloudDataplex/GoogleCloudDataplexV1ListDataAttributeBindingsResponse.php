<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListDataAttributeBindingsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  protected $dataAttributeBindingsType = GoogleCloudDataplexV1DataAttributeBinding::class;
  protected $dataAttributeBindingsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachableLocations;

  
  public function setDataAttributeBindings($dataAttributeBindings)
  {
    $this->dataAttributeBindings = $dataAttributeBindings;
  }
  
  public function getDataAttributeBindings()
  {
    return $this->dataAttributeBindings;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachableLocations($unreachableLocations)
  {
    $this->unreachableLocations = $unreachableLocations;
  }
  
  public function getUnreachableLocations()
  {
    return $this->unreachableLocations;
  }
}


class_alias(GoogleCloudDataplexV1ListDataAttributeBindingsResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListDataAttributeBindingsResponse');
