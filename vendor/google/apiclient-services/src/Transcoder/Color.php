<?php


namespace Google\Service\Transcoder;

class Color extends \Google\Model
{
  
  public $brightness;
  
  public $contrast;
  
  public $saturation;

  public function setBrightness($brightness)
  {
    $this->brightness = $brightness;
  }
  public function getBrightness()
  {
    return $this->brightness;
  }
  public function setContrast($contrast)
  {
    $this->contrast = $contrast;
  }
  public function getContrast()
  {
    return $this->contrast;
  }
  public function setSaturation($saturation)
  {
    $this->saturation = $saturation;
  }
  public function getSaturation()
  {
    return $this->saturation;
  }
}


class_alias(Color::class, 'Google_Service_Transcoder_Color');
