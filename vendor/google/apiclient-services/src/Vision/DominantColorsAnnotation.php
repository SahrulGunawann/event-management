<?php


namespace Google\Service\Vision;

class DominantColorsAnnotation extends \Google\Collection
{
  protected $collection_key = 'colors';
  protected $colorsType = ColorInfo::class;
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


class_alias(DominantColorsAnnotation::class, 'Google_Service_Vision_DominantColorsAnnotation');
