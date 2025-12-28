<?php


namespace Google\Service\Slides;

class ColorScheme extends \Google\Collection
{
  protected $collection_key = 'colors';
  protected $colorsType = ThemeColorPair::class;
  protected $colorsDataType = 'array';

  
  public function setColors($colors)
  {
    $this->colors = $colors;
  }
  
  public function getColors()
  {
    return $this->colors;
  }
}


class_alias(ColorScheme::class, 'Google_Service_Slides_ColorScheme');
