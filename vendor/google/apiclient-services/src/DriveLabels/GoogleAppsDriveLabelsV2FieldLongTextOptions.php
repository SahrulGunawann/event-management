<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2FieldLongTextOptions extends \Google\Model
{
  
  public $maxLength;
  
  public $minLength;

  
  public function setMaxLength($maxLength)
  {
    $this->maxLength = $maxLength;
  }
  
  public function getMaxLength()
  {
    return $this->maxLength;
  }
  
  public function setMinLength($minLength)
  {
    $this->minLength = $minLength;
  }
  
  public function getMinLength()
  {
    return $this->minLength;
  }
}


class_alias(GoogleAppsDriveLabelsV2FieldLongTextOptions::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2FieldLongTextOptions');
