<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListKeyValueEntriesResponse extends \Google\Collection
{
  protected $collection_key = 'keyValueEntries';
  protected $keyValueEntriesType = GoogleCloudApigeeV1KeyValueEntry::class;
  protected $keyValueEntriesDataType = 'array';
  
  public $nextPageToken;

  
  public function setKeyValueEntries($keyValueEntries)
  {
    $this->keyValueEntries = $keyValueEntries;
  }
  
  public function getKeyValueEntries()
  {
    return $this->keyValueEntries;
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


class_alias(GoogleCloudApigeeV1ListKeyValueEntriesResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListKeyValueEntriesResponse');
