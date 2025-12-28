<?php


namespace Google\Service\Slides;

class WeightedFontFamily extends \Google\Model
{
  
  public $fontFamily;
  
  public $weight;

  
  public function setFontFamily($fontFamily)
  {
    $this->fontFamily = $fontFamily;
  }
  
  public function getFontFamily()
  {
    return $this->fontFamily;
  }
  
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(WeightedFontFamily::class, 'Google_Service_Slides_WeightedFontFamily');
