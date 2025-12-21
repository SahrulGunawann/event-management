<?php


namespace Google\Service\SaaSServiceManagement;

class ListTenantsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $tenantsType = Tenant::class;
  protected $tenantsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTenants($tenants)
  {
    $this->tenants = $tenants;
  }
  
  public function getTenants()
  {
    return $this->tenants;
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


class_alias(ListTenantsResponse::class, 'Google_Service_SaaSServiceManagement_ListTenantsResponse');
