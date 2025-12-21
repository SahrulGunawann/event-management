<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListDataAttributesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  protected $dataAttributesType = GoogleCloudDataplexV1DataAttribute::class;
  protected $dataAttributesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachableLocations;

  
  public function setDataAttributes($dataAttributes)
  {
    $this->dataAttributes = $dataAttributes;
  }
  
  public function getDataAttributes()
  {
    return $this->dataAttributes;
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


class_alias(GoogleCloudDataplexV1ListDataAttributesResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListDataAttributesResponse');
