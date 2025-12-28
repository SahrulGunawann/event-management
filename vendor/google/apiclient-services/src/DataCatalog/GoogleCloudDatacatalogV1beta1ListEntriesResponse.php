<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1ListEntriesResponse extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = GoogleCloudDatacatalogV1beta1Entry::class;
  protected $entriesDataType = 'array';
  public $nextPageToken;

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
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


class_alias(GoogleCloudDatacatalogV1beta1ListEntriesResponse::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1ListEntriesResponse');
