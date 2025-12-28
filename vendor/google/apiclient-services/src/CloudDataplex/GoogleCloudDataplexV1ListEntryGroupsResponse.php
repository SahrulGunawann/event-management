<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListEntryGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  protected $entryGroupsType = GoogleCloudDataplexV1EntryGroup::class;
  protected $entryGroupsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachableLocations;

  
  public function setEntryGroups($entryGroups)
  {
    $this->entryGroups = $entryGroups;
  }
  
  public function getEntryGroups()
  {
    return $this->entryGroups;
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


class_alias(GoogleCloudDataplexV1ListEntryGroupsResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListEntryGroupsResponse');
