<?php


namespace Google\Service\Adsense;

class ListAdClientsResponse extends \Google\Collection
{
  protected $collection_key = 'adClients';
  protected $adClientsType = AdClient::class;
  protected $adClientsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAdClients($adClients)
  {
    $this->adClients = $adClients;
  }
  
  public function getAdClients()
  {
    return $this->adClients;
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


class_alias(ListAdClientsResponse::class, 'Google_Service_Adsense_ListAdClientsResponse');
