<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p3beta1DominantColorsAnnotation extends \Google\Collection
{
  protected $collection_key = 'colors';
  protected $colorsType = GoogleCloudVisionV1p3beta1ColorInfo::class;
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


class_alias(GoogleCloudVisionV1p3beta1DominantColorsAnnotation::class, 'Google_Service_Vision_GoogleCloudVisionV1p3beta1DominantColorsAnnotation');
