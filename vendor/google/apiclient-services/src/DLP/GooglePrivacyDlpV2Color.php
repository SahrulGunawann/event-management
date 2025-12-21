<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Color extends \Google\Model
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


class_alias(GooglePrivacyDlpV2Color::class, 'Google_Service_DLP_GooglePrivacyDlpV2Color');
