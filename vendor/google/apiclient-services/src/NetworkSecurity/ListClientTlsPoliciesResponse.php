<?php


namespace Google\Service\NetworkSecurity;

class ListClientTlsPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'clientTlsPolicies';
  protected $clientTlsPoliciesType = ClientTlsPolicy::class;
  protected $clientTlsPoliciesDataType = 'array';
  
  public $nextPageToken;

  
  public function setClientTlsPolicies($clientTlsPolicies)
  {
    $this->clientTlsPolicies = $clientTlsPolicies;
  }
  
  public function getClientTlsPolicies()
  {
    return $this->clientTlsPolicies;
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


class_alias(ListClientTlsPoliciesResponse::class, 'Google_Service_NetworkSecurity_ListClientTlsPoliciesResponse');
