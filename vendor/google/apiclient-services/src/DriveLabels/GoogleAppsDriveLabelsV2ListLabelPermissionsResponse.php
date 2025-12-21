<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2ListLabelPermissionsResponse extends \Google\Collection
{
  protected $collection_key = 'labelPermissions';
  protected $labelPermissionsType = GoogleAppsDriveLabelsV2LabelPermission::class;
  protected $labelPermissionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setLabelPermissions($labelPermissions)
  {
    $this->labelPermissions = $labelPermissions;
  }
  
  public function getLabelPermissions()
  {
    return $this->labelPermissions;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleAppsDriveLabelsV2ListLabelPermissionsResponse::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2ListLabelPermissionsResponse');
