<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2DeleteLabelPermissionRequest extends \Google\Model
{
  
  public $name;
  
  public $useAdminAccess;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUseAdminAccess($useAdminAccess)
  {
    $this->useAdminAccess = $useAdminAccess;
  }
  
  public function getUseAdminAccess()
  {
    return $this->useAdminAccess;
  }
}


class_alias(GoogleAppsDriveLabelsV2DeleteLabelPermissionRequest::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2DeleteLabelPermissionRequest');
