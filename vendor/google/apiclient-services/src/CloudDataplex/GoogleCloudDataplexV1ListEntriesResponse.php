<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListEntriesResponse extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = GoogleCloudDataplexV1Entry::class;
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


class_alias(GoogleCloudDataplexV1ListEntriesResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListEntriesResponse');
