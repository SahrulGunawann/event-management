<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2BadgeConfig extends \Google\Model
{
  protected $colorType = GoogleTypeColor::class;
  protected $colorDataType = '';
  
  public $priorityOverride;

  
  public function setColor(GoogleTypeColor $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setPriorityOverride($priorityOverride)
  {
    $this->priorityOverride = $priorityOverride;
  }
  
  public function getPriorityOverride()
  {
    return $this->priorityOverride;
  }
}


class_alias(GoogleAppsDriveLabelsV2BadgeConfig::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2BadgeConfig');
