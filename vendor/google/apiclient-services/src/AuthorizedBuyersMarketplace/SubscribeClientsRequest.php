<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class SubscribeClientsRequest extends \Google\Collection
{
  protected $collection_key = 'clients';
  
  public $clients;

  
  public function setClients($clients)
  {
    $this->clients = $clients;
  }
  
  public function getClients()
  {
    return $this->clients;
  }
}


class_alias(SubscribeClientsRequest::class, 'Google_Service_AuthorizedBuyersMarketplace_SubscribeClientsRequest');
