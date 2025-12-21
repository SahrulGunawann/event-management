<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2ListLimits extends \Google\Model
{
  
  public $maxEntries;

  
  public function setMaxEntries($maxEntries)
  {
    $this->maxEntries = $maxEntries;
  }
  
  public function getMaxEntries()
  {
    return $this->maxEntries;
  }
}


class_alias(GoogleAppsDriveLabelsV2ListLimits::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2ListLimits');
