<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2UpdateLabelPermissionRequest extends \Google\Model
{
  protected $labelPermissionType = GoogleAppsDriveLabelsV2LabelPermission::class;
  protected $labelPermissionDataType = '';
  
  public $parent;
  
  public $useAdminAccess;

  
  public function setLabelPermission(GoogleAppsDriveLabelsV2LabelPermission $labelPermission)
  {
    $this->labelPermission = $labelPermission;
  }
  
  public function getLabelPermission()
  {
    return $this->labelPermission;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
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


class_alias(GoogleAppsDriveLabelsV2UpdateLabelPermissionRequest::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2UpdateLabelPermissionRequest');
