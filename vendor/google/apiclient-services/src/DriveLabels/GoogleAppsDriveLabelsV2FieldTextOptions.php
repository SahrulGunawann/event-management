<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2FieldTextOptions extends \Google\Model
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


class_alias(GoogleAppsDriveLabelsV2FieldTextOptions::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2FieldTextOptions');
