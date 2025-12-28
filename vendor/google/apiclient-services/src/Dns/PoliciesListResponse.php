<?php


namespace Google\Service\Dns;

class PoliciesListResponse extends \Google\Collection
{
  protected $collection_key = 'policies';
  
  public $kind;
  
  public $nextPageToken;
  protected $policiesType = Policy::class;
  protected $policiesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPolicies($policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
}


class_alias(PoliciesListResponse::class, 'Google_Service_Dns_PoliciesListResponse');
