<?php


namespace Google\Service\GKEOnPrem;

class VmwareDhcpIpConfig extends \Google\Model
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


class_alias(VmwareDhcpIpConfig::class, 'Google_Service_GKEOnPrem_VmwareDhcpIpConfig');
