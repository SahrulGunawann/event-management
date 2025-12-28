<?php


namespace Google\Service\AirQuality;

class HealthRecommendations extends \Google\Model
{
  
  public $athletes;
  
  public $children;
  
  public $elderly;
  
  public $generalPopulation;
  
  public $heartDiseasePopulation;
  
  public $lungDiseasePopulation;
  
  public $pregnantWomen;

  
  public function setAthletes($athletes)
  {
    $this->athletes = $athletes;
  }
  
  public function getAthletes()
  {
    return $this->athletes;
  }
  
  public function setChildren($children)
  {
    $this->children = $children;
  }
  
  public function getChildren()
  {
    return $this->children;
  }
  
  public function setElderly($elderly)
  {
    $this->elderly = $elderly;
  }
  
  public function getElderly()
  {
    return $this->elderly;
  }
  
  public function setGeneralPopulation($generalPopulation)
  {
    $this->generalPopulation = $generalPopulation;
  }
  
  public function getGeneralPopulation()
  {
    return $this->generalPopulation;
  }
  
  public function setHeartDiseasePopulation($heartDiseasePopulation)
  {
    $this->heartDiseasePopulation = $heartDiseasePopulation;
  }
  
  public function getHeartDiseasePopulation()
  {
    return $this->heartDiseasePopulation;
  }
  
  public function setLungDiseasePopulation($lungDiseasePopulation)
  {
    $this->lungDiseasePopulation = $lungDiseasePopulation;
  }
  
  public function getLungDiseasePopulation()
  {
    return $this->lungDiseasePopulation;
  }
  
  public function setPregnantWomen($pregnantWomen)
  {
    $this->pregnantWomen = $pregnantWomen;
  }
  
  public function getPregnantWomen()
  {
    return $this->pregnantWomen;
  }
}


class_alias(HealthRecommendations::class, 'Google_Service_AirQuality_HealthRecommendations');
