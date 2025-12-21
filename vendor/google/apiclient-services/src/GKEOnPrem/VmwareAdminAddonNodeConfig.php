<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminAddonNodeConfig extends \Google\Model
{
  protected $autoResizeConfigType = VmwareAutoResizeConfig::class;
  protected $autoResizeConfigDataType = '';

  
  public function setAutoResizeConfig(VmwareAutoResizeConfig $autoResizeConfig)
  {
    $this->autoResizeConfig = $autoResizeConfig;
  }
  
  public function getAutoResizeConfig()
  {
    return $this->autoResizeConfig;
  }
}


class_alias(VmwareAdminAddonNodeConfig::class, 'Google_Service_GKEOnPrem_VmwareAdminAddonNodeConfig');
