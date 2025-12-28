<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2UserCapabilities extends \Google\Model
{
  
  public $canAccessLabelManager;
  
  public $canAdministrateLabels;
  
  public $canCreateAdminLabels;
  
  public $canCreateSharedLabels;
  
  public $name;

  
  public function setCanAccessLabelManager($canAccessLabelManager)
  {
    $this->canAccessLabelManager = $canAccessLabelManager;
  }
  
  public function getCanAccessLabelManager()
  {
    return $this->canAccessLabelManager;
  }
  
  public function setCanAdministrateLabels($canAdministrateLabels)
  {
    $this->canAdministrateLabels = $canAdministrateLabels;
  }
  
  public function getCanAdministrateLabels()
  {
    return $this->canAdministrateLabels;
  }
  
  public function setCanCreateAdminLabels($canCreateAdminLabels)
  {
    $this->canCreateAdminLabels = $canCreateAdminLabels;
  }
  
  public function getCanCreateAdminLabels()
  {
    return $this->canCreateAdminLabels;
  }
  
  public function setCanCreateSharedLabels($canCreateSharedLabels)
  {
    $this->canCreateSharedLabels = $canCreateSharedLabels;
  }
  
  public function getCanCreateSharedLabels()
  {
    return $this->canCreateSharedLabels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleAppsDriveLabelsV2UserCapabilities::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2UserCapabilities');
