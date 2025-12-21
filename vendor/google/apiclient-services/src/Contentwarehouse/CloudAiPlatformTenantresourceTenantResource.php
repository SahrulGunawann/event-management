<?php


namespace Google\Service\Contentwarehouse;

class CloudAiPlatformTenantresourceTenantResource extends \Google\Collection
{
  protected $collection_key = 'tenantProjectResources';
  protected $p4ServiceAccountsType = CloudAiPlatformTenantresourceServiceAccountIdentity::class;
  protected $p4ServiceAccountsDataType = 'array';
  protected $tenantProjectResourcesType = CloudAiPlatformTenantresourceTenantProjectResource::class;
  protected $tenantProjectResourcesDataType = 'array';

  
  public function setP4ServiceAccounts($p4ServiceAccounts)
  {
    $this->p4ServiceAccounts = $p4ServiceAccounts;
  }
  
  public function getP4ServiceAccounts()
  {
    return $this->p4ServiceAccounts;
  }
  
  public function setTenantProjectResources($tenantProjectResources)
  {
    $this->tenantProjectResources = $tenantProjectResources;
  }
  
  public function getTenantProjectResources()
  {
    return $this->tenantProjectResources;
  }
}


class_alias(CloudAiPlatformTenantresourceTenantResource::class, 'Google_Service_Contentwarehouse_CloudAiPlatformTenantresourceTenantResource');
