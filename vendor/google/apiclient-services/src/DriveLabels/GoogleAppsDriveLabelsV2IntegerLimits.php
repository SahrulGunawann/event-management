<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2IntegerLimits extends \Google\Model
{
  
  public $maxValue;
  
  public $minValue;

  
  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  
  public function setMinValue($minValue)
  {
    $this->minValue = $minValue;
  }
  
  public function getMinValue()
  {
    return $this->minValue;
  }
}


class_alias(GoogleAppsDriveLabelsV2IntegerLimits::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2IntegerLimits');
