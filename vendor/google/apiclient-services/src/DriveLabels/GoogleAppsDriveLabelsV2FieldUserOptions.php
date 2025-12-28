<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2FieldUserOptions extends \Google\Model
{
  protected $listOptionsType = GoogleAppsDriveLabelsV2FieldListOptions::class;
  protected $listOptionsDataType = '';

  
  public function setListOptions(GoogleAppsDriveLabelsV2FieldListOptions $listOptions)
  {
    $this->listOptions = $listOptions;
  }
  
  public function getListOptions()
  {
    return $this->listOptions;
  }
}


class_alias(GoogleAppsDriveLabelsV2FieldUserOptions::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2FieldUserOptions');
