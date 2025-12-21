<?php


namespace Google\Service\Networkconnectivity;

class QueryHubStatusResponse extends \Google\Collection
{
  protected $collection_key = 'hubStatusEntries';
  protected $hubStatusEntriesType = HubStatusEntry::class;
  protected $hubStatusEntriesDataType = 'array';
  
  public $nextPageToken;

  
  public function setHubStatusEntries($hubStatusEntries)
  {
    $this->hubStatusEntries = $hubStatusEntries;
  }
  
  public function getHubStatusEntries()
  {
    return $this->hubStatusEntries;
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


class_alias(QueryHubStatusResponse::class, 'Google_Service_Networkconnectivity_QueryHubStatusResponse');
