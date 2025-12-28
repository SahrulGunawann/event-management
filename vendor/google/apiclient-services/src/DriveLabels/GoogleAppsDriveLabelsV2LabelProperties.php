<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2LabelProperties extends \Google\Model
{
  
  public $description;
  
  public $title;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleAppsDriveLabelsV2LabelProperties::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2LabelProperties');
