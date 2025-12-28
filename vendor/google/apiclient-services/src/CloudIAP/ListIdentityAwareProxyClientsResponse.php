<?php


namespace Google\Service\CloudIAP;

class ListIdentityAwareProxyClientsResponse extends \Google\Collection
{
  protected $collection_key = 'identityAwareProxyClients';
  protected $identityAwareProxyClientsType = IdentityAwareProxyClient::class;
  protected $identityAwareProxyClientsDataType = 'array';
  
  public $nextPageToken;

  
  public function setIdentityAwareProxyClients($identityAwareProxyClients)
  {
    $this->identityAwareProxyClients = $identityAwareProxyClients;
  }
  
  public function getIdentityAwareProxyClients()
  {
    return $this->identityAwareProxyClients;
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


class_alias(ListIdentityAwareProxyClientsResponse::class, 'Google_Service_CloudIAP_ListIdentityAwareProxyClientsResponse');
