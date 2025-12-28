<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p3beta1ImageProperties extends \Google\Model
{
  protected $dominantColorsType = GoogleCloudVisionV1p3beta1DominantColorsAnnotation::class;
  protected $dominantColorsDataType = '';

  
  public function setDominantColors(GoogleCloudVisionV1p3beta1DominantColorsAnnotation $dominantColors)
  {
    $this->dominantColors = $dominantColors;
  }
  
  public function getDominantColors()
  {
    return $this->dominantColors;
  }
}


class_alias(GoogleCloudVisionV1p3beta1ImageProperties::class, 'Google_Service_Vision_GoogleCloudVisionV1p3beta1ImageProperties');
