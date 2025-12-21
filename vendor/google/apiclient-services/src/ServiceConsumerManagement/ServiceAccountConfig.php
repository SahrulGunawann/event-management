<?php


namespace Google\Service\ServiceConsumerManagement;

class ServiceAccountConfig extends \Google\Collection
{
  protected $collection_key = 'tenantProjectRoles';
  
  public $accountId;
  
  public $tenantProjectRoles;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setTenantProjectRoles($tenantProjectRoles)
  {
    $this->tenantProjectRoles = $tenantProjectRoles;
  }
  
  public function getTenantProjectRoles()
  {
    return $this->tenantProjectRoles;
  }
}


class_alias(ServiceAccountConfig::class, 'Google_Service_ServiceConsumerManagement_ServiceAccountConfig');
