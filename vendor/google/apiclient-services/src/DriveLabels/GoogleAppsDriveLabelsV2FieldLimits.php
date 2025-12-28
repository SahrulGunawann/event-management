<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2FieldLimits extends \Google\Model
{
  protected $dateLimitsType = GoogleAppsDriveLabelsV2DateLimits::class;
  protected $dateLimitsDataType = '';
  protected $integerLimitsType = GoogleAppsDriveLabelsV2IntegerLimits::class;
  protected $integerLimitsDataType = '';
  protected $longTextLimitsType = GoogleAppsDriveLabelsV2LongTextLimits::class;
  protected $longTextLimitsDataType = '';
  
  public $maxDescriptionLength;
  
  public $maxDisplayNameLength;
  
  public $maxIdLength;
  protected $selectionLimitsType = GoogleAppsDriveLabelsV2SelectionLimits::class;
  protected $selectionLimitsDataType = '';
  protected $textLimitsType = GoogleAppsDriveLabelsV2TextLimits::class;
  protected $textLimitsDataType = '';
  protected $userLimitsType = GoogleAppsDriveLabelsV2UserLimits::class;
  protected $userLimitsDataType = '';

  
  public function setDateLimits(GoogleAppsDriveLabelsV2DateLimits $dateLimits)
  {
    $this->dateLimits = $dateLimits;
  }
  
  public function getDateLimits()
  {
    return $this->dateLimits;
  }
  
  public function setIntegerLimits(GoogleAppsDriveLabelsV2IntegerLimits $integerLimits)
  {
    $this->integerLimits = $integerLimits;
  }
  
  public function getIntegerLimits()
  {
    return $this->integerLimits;
  }
  
  public function setLongTextLimits(GoogleAppsDriveLabelsV2LongTextLimits $longTextLimits)
  {
    $this->longTextLimits = $longTextLimits;
  }
  
  public function getLongTextLimits()
  {
    return $this->longTextLimits;
  }
  
  public function setMaxDescriptionLength($maxDescriptionLength)
  {
    $this->maxDescriptionLength = $maxDescriptionLength;
  }
  
  public function getMaxDescriptionLength()
  {
    return $this->maxDescriptionLength;
  }
  
  public function setMaxDisplayNameLength($maxDisplayNameLength)
  {
    $this->maxDisplayNameLength = $maxDisplayNameLength;
  }
  
  public function getMaxDisplayNameLength()
  {
    return $this->maxDisplayNameLength;
  }
  
  public function setMaxIdLength($maxIdLength)
  {
    $this->maxIdLength = $maxIdLength;
  }
  
  public function getMaxIdLength()
  {
    return $this->maxIdLength;
  }
  
  public function setSelectionLimits(GoogleAppsDriveLabelsV2SelectionLimits $selectionLimits)
  {
    $this->selectionLimits = $selectionLimits;
  }
  
  public function getSelectionLimits()
  {
    return $this->selectionLimits;
  }
  
  public function setTextLimits(GoogleAppsDriveLabelsV2TextLimits $textLimits)
  {
    $this->textLimits = $textLimits;
  }
  
  public function getTextLimits()
  {
    return $this->textLimits;
  }
  
  public function setUserLimits(GoogleAppsDriveLabelsV2UserLimits $userLimits)
  {
    $this->userLimits = $userLimits;
  }
  
  public function getUserLimits()
  {
    return $this->userLimits;
  }
}


class_alias(GoogleAppsDriveLabelsV2FieldLimits::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2FieldLimits');
