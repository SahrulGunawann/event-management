<?php


namespace Google\Service\Safebrowsing;

class FetchThreatListUpdatesRequest extends \Google\Collection
{
  protected $collection_key = 'listUpdateRequests';
  protected $clientType = ClientInfo::class;
  protected $clientDataType = '';
  public $client;
  protected $listUpdateRequestsType = ListUpdateRequest::class;
  protected $listUpdateRequestsDataType = 'array';
  public $listUpdateRequests;

  
  public function setClient(ClientInfo $client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
  
  public function setListUpdateRequests($listUpdateRequests)
  {
    $this->listUpdateRequests = $listUpdateRequests;
  }
  
  public function getListUpdateRequests()
  {
    return $this->listUpdateRequests;
  }
}


class_alias(FetchThreatListUpdatesRequest::class, 'Google_Service_Safebrowsing_FetchThreatListUpdatesRequest');
