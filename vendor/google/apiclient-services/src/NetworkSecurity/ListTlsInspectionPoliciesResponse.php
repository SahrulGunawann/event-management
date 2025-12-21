<?php


namespace Google\Service\NetworkSecurity;

class ListTlsInspectionPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $tlsInspectionPoliciesType = TlsInspectionPolicy::class;
  protected $tlsInspectionPoliciesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTlsInspectionPolicies($tlsInspectionPolicies)
  {
    $this->tlsInspectionPolicies = $tlsInspectionPolicies;
  }
  
  public function getTlsInspectionPolicies()
  {
    return $this->tlsInspectionPolicies;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListTlsInspectionPoliciesResponse::class, 'Google_Service_NetworkSecurity_ListTlsInspectionPoliciesResponse');
