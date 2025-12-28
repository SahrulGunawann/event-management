<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class UnsubscribeClientsRequest extends \Google\Collection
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


class_alias(UnsubscribeClientsRequest::class, 'Google_Service_AuthorizedBuyersMarketplace_UnsubscribeClientsRequest');
