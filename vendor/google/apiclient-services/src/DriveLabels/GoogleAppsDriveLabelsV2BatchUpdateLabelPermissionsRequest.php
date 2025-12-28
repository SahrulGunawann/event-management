<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2BatchUpdateLabelPermissionsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = GoogleAppsDriveLabelsV2UpdateLabelPermissionRequest::class;
  protected $requestsDataType = 'array';
  
  public $useAdminAccess;

  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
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


class_alias(GoogleAppsDriveLabelsV2BatchUpdateLabelPermissionsRequest::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2BatchUpdateLabelPermissionsRequest');
