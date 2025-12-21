<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListEntryTypesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  protected $entryTypesType = GoogleCloudDataplexV1EntryType::class;
  protected $entryTypesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachableLocations;

  
  public function setEntryTypes($entryTypes)
  {
    $this->entryTypes = $entryTypes;
  }
  
  public function getEntryTypes()
  {
    return $this->entryTypes;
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


class_alias(GoogleCloudDataplexV1ListEntryTypesResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListEntryTypesResponse');
