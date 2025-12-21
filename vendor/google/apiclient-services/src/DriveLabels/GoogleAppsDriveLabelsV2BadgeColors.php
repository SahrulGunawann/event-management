<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2BadgeColors extends \Google\Model
{
  protected $backgroundColorType = GoogleTypeColor::class;
  protected $backgroundColorDataType = '';
  protected $foregroundColorType = GoogleTypeColor::class;
  protected $foregroundColorDataType = '';
  protected $soloColorType = GoogleTypeColor::class;
  protected $soloColorDataType = '';

  
  public function setBackgroundColor(GoogleTypeColor $backgroundColor)
  {
    $this->backgroundColor = $backgroundColor;
  }
  
  public function getBackgroundColor()
  {
    return $this->backgroundColor;
  }
  
  public function setForegroundColor(GoogleTypeColor $foregroundColor)
  {
    $this->foregroundColor = $foregroundColor;
  }
  
  public function getForegroundColor()
  {
    return $this->foregroundColor;
  }
  
  public function setSoloColor(GoogleTypeColor $soloColor)
  {
    $this->soloColor = $soloColor;
  }
  
  public function getSoloColor()
  {
    return $this->soloColor;
  }
}


class_alias(GoogleAppsDriveLabelsV2BadgeColors::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2BadgeColors');
