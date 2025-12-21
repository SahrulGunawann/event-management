<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2BatchUpdateLabelPermissionsResponse extends \Google\Collection
{
  protected $collection_key = 'permissions';
  protected $permissionsType = GoogleAppsDriveLabelsV2LabelPermission::class;
  protected $permissionsDataType = 'array';

  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
}


class_alias(GoogleAppsDriveLabelsV2BatchUpdateLabelPermissionsResponse::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2BatchUpdateLabelPermissionsResponse');
