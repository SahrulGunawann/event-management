<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ColorInfo extends \Google\Collection
{
  protected $collection_key = 'colors';
  
  public $colorFamilies;
  
  public $colors;

  
  public function setColorFamilies($colorFamilies)
  {
    $this->colorFamilies = $colorFamilies;
  }
  
  public function getColorFamilies()
  {
    return $this->colorFamilies;
  }
  
  public function setColors($colors)
  {
    $this->colors = $colors;
  }
  
  public function getColors()
  {
    return $this->colors;
  }
}


class_alias(GoogleCloudRetailV2ColorInfo::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ColorInfo');
