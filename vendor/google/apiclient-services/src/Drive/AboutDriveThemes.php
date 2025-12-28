<?php


namespace Google\Service\Drive;

class AboutDriveThemes extends \Google\Model
{
  
  public $backgroundImageLink;
  
  public $colorRgb;
  
  public $id;

  
  public function setBackgroundImageLink($backgroundImageLink)
  {
    $this->backgroundImageLink = $backgroundImageLink;
  }
  
  public function getBackgroundImageLink()
  {
    return $this->backgroundImageLink;
  }
  
  public function setColorRgb($colorRgb)
  {
    $this->colorRgb = $colorRgb;
  }
  
  public function getColorRgb()
  {
    return $this->colorRgb;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(AboutDriveThemes::class, 'Google_Service_Drive_AboutDriveThemes');
