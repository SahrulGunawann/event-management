<?php


namespace Google\Service\Docs;

class Color extends \Google\Model
{
  protected $rgbColorType = RgbColor::class;
  protected $rgbColorDataType = '';

  
  public function setRgbColor(RgbColor $rgbColor)
  {
    $this->rgbColor = $rgbColor;
  }
  
  public function getRgbColor()
  {
    return $this->rgbColor;
  }
}


class_alias(Color::class, 'Google_Service_Docs_Color');
