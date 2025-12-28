<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2FieldDateOptions extends \Google\Model
{
  
  public const DATE_FORMAT_TYPE_DATE_FORMAT_UNSPECIFIED = 'DATE_FORMAT_UNSPECIFIED';
  
  public const DATE_FORMAT_TYPE_LONG_DATE = 'LONG_DATE';
  
  public const DATE_FORMAT_TYPE_SHORT_DATE = 'SHORT_DATE';
  
  public $dateFormat;
  
  public $dateFormatType;
  protected $maxValueType = GoogleTypeDate::class;
  protected $maxValueDataType = '';
  protected $minValueType = GoogleTypeDate::class;
  protected $minValueDataType = '';

  
  public function setDateFormat($dateFormat)
  {
    $this->dateFormat = $dateFormat;
  }
  
  public function getDateFormat()
  {
    return $this->dateFormat;
  }
  
  public function setDateFormatType($dateFormatType)
  {
    $this->dateFormatType = $dateFormatType;
  }
  
  public function getDateFormatType()
  {
    return $this->dateFormatType;
  }
  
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


class_alias(GoogleAppsDriveLabelsV2FieldDateOptions::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2FieldDateOptions');
