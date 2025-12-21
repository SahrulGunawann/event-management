<?php


namespace Google\Service\CloudIAP;

class GcipSettings extends \Google\Collection
{
  protected $collection_key = 'tenantIds';
  
  public $loginPageUri;
  
  public $tenantIds;

  
  public function setLoginPageUri($loginPageUri)
  {
    $this->loginPageUri = $loginPageUri;
  }
  
  public function getLoginPageUri()
  {
    return $this->loginPageUri;
  }
  
  public function setTenantIds($tenantIds)
  {
    $this->tenantIds = $tenantIds;
  }
  
  public function getTenantIds()
  {
    return $this->tenantIds;
  }
}


class_alias(GcipSettings::class, 'Google_Service_CloudIAP_GcipSettings');
