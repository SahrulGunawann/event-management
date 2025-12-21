<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ListEntryGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'entryGroups';
  protected $entryGroupsType = GoogleCloudDatacatalogV1EntryGroup::class;
  protected $entryGroupsDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(GoogleCloudDatacatalogV1ListEntryGroupsResponse::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ListEntryGroupsResponse');
