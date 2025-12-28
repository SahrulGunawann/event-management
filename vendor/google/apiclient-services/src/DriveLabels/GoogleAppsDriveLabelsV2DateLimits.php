<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2DateLimits extends \Google\Model
{
  protected $maxValueType = GoogleTypeDate::class;
  protected $maxValueDataType = '';
  protected $minValueType = GoogleTypeDate::class;
  protected $minValueDataType = '';

  
  public function setMaxValue(GoogleTypeDate $maxValue)
  {
    $this->maxValue = $maxValue;
  }
  
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  
  public function setMinValue(GoogleTypeDate $minValue)
  {
    $this->minValue = $minValue;
  }
  
  public function getMinValue()
  {
    return $this->minValue;
  }
}


class_alias(GoogleAppsDriveLabelsV2DateLimits::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2DateLimits');
