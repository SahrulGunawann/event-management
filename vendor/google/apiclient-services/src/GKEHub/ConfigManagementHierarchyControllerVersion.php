<?php


namespace Google\Service\GKEHub;

class ConfigManagementHierarchyControllerVersion extends \Google\Model
{
  
  public $extension;
  
  public $hnc;

  
  public function setExtension($extension)
  {
    $this->extension = $extension;
  }
  
  public function getExtension()
  {
    return $this->extension;
  }
  
  public function setHnc($hnc)
  {
    $this->hnc = $hnc;
  }
  
  public function getHnc()
  {
    return $this->hnc;
  }
}


class_alias(ConfigManagementHierarchyControllerVersion::class, 'Google_Service_GKEHub_ConfigManagementHierarchyControllerVersion');
