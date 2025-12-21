<?php


namespace Google\Service\SecureSourceManager;

class WorkforceIdentityFederationConfig extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(WorkforceIdentityFederationConfig::class, 'Google_Service_SecureSourceManager_WorkforceIdentityFederationConfig');
