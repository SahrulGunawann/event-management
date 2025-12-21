<?php


namespace Google\Service\Storagetransfer;

class FederatedIdentityConfig extends \Google\Model
{
  
  public $clientId;
  
  public $tenantId;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setTenantId($tenantId)
  {
    $this->tenantId = $tenantId;
  }
  
  public function getTenantId()
  {
    return $this->tenantId;
  }
}


class_alias(FederatedIdentityConfig::class, 'Google_Service_Storagetransfer_FederatedIdentityConfig');
