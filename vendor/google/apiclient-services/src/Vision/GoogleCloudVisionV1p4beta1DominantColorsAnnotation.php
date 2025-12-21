<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1DominantColorsAnnotation extends \Google\Collection
{
  protected $collection_key = 'colors';
  protected $colorsType = GoogleCloudVisionV1p4beta1ColorInfo::class;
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


class_alias(GoogleCloudVisionV1p4beta1DominantColorsAnnotation::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1DominantColorsAnnotation');
