<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminPreparedSecretsConfig extends \Google\Model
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


class_alias(VmwareAdminPreparedSecretsConfig::class, 'Google_Service_GKEOnPrem_VmwareAdminPreparedSecretsConfig');
