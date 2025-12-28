<?php


namespace Google\Service\Solar;

class SizeAndSunshineStats extends \Google\Collection
{
  protected $collection_key = 'sunshineQuantiles';
  
  public $areaMeters2;
  
  public $groundAreaMeters2;
  
  public $sunshineQuantiles;

  
  public function setAreaMeters2($areaMeters2)
  {
    $this->areaMeters2 = $areaMeters2;
  }
  
  public function getAreaMeters2()
  {
    return $this->areaMeters2;
  }
  
  public function setGroundAreaMeters2($groundAreaMeters2)
  {
    $this->groundAreaMeters2 = $groundAreaMeters2;
  }
  
  public function getGroundAreaMeters2()
  {
    return $this->groundAreaMeters2;
  }
  
  public function setSunshineQuantiles($sunshineQuantiles)
  {
    $this->sunshineQuantiles = $sunshineQuantiles;
  }
  
  public function getSunshineQuantiles()
  {
    return $this->sunshineQuantiles;
  }
}


class_alias(SizeAndSunshineStats::class, 'Google_Service_Solar_SizeAndSunshineStats');
