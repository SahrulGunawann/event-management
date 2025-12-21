<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSColorMapIntColor extends \Google\Model
{
  
  public $blue;
  
  public $green;
  
  public $red;

  
  public function setBlue($blue)
  {
    $this->blue = $blue;
  }
  
  public function getBlue()
  {
    return $this->blue;
  }
  
  public function setGreen($green)
  {
    $this->green = $green;
  }
  
  public function getGreen()
  {
    return $this->green;
  }
  
  public function setRed($red)
  {
    $this->red = $red;
  }
  
  public function getRed()
  {
    return $this->red;
  }
}


class_alias(XPSColorMapIntColor::class, 'Google_Service_CloudNaturalLanguage_XPSColorMapIntColor');
