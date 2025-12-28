<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListAspectTypesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  protected $aspectTypesType = GoogleCloudDataplexV1AspectType::class;
  protected $aspectTypesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachableLocations;

  
  public function setAspectTypes($aspectTypes)
  {
    $this->aspectTypes = $aspectTypes;
  }
  
  public function getAspectTypes()
  {
    return $this->aspectTypes;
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


class_alias(GoogleCloudDataplexV1ListAspectTypesResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListAspectTypesResponse');
