<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2UserLimits extends \Google\Model
{
  protected $listLimitsType = GoogleAppsDriveLabelsV2ListLimits::class;
  protected $listLimitsDataType = '';

  
  public function setListLimits(GoogleAppsDriveLabelsV2ListLimits $listLimits)
  {
    $this->listLimits = $listLimits;
  }
  
  public function getListLimits()
  {
    return $this->listLimits;
  }
}


class_alias(GoogleAppsDriveLabelsV2UserLimits::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2UserLimits');
