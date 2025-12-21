<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class ListClientsResponse extends \Google\Collection
{
  protected $collection_key = 'clients';
  protected $clientsType = Client::class;
  protected $clientsDataType = 'array';
  
  public $nextPageToken;

  
  public function setClients($clients)
  {
    $this->clients = $clients;
  }
  
  public function getClients()
  {
    return $this->clients;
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


class_alias(ListClientsResponse::class, 'Google_Service_AuthorizedBuyersMarketplace_ListClientsResponse');
