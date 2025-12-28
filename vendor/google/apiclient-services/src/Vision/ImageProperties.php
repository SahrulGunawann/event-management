<?php


namespace Google\Service\Vision;

class ImageProperties extends \Google\Model
{
  protected $dominantColorsType = DominantColorsAnnotation::class;
  protected $dominantColorsDataType = '';

  
  public function setDominantColors(DominantColorsAnnotation $dominantColors)
  {
    $this->dominantColors = $dominantColors;
  }
  
  public function getDominantColors()
  {
    return $this->dominantColors;
  }
}


class_alias(ImageProperties::class, 'Google_Service_Vision_ImageProperties');
