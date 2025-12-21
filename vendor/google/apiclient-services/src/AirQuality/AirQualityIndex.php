<?php


namespace Google\Service\AirQuality;

class AirQualityIndex extends \Google\Model
{
  
  public $aqi;
  
  public $aqiDisplay;
  
  public $category;
  
  public $code;
  protected $colorType = Color::class;
  protected $colorDataType = '';
  
  public $displayName;
  
  public $dominantPollutant;

  
  public function setAqi($aqi)
  {
    $this->aqi = $aqi;
  }
  
  public function getAqi()
  {
    return $this->aqi;
  }
  
  public function setAqiDisplay($aqiDisplay)
  {
    $this->aqiDisplay = $aqiDisplay;
  }
  
  public function getAqiDisplay()
  {
    return $this->aqiDisplay;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setColor(Color $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDominantPollutant($dominantPollutant)
  {
    $this->dominantPollutant = $dominantPollutant;
  }
  
  public function getDominantPollutant()
  {
    return $this->dominantPollutant;
  }
}


class_alias(AirQualityIndex::class, 'Google_Service_AirQuality_AirQualityIndex');
