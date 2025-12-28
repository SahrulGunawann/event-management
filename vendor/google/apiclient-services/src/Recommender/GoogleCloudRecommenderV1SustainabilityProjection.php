<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1SustainabilityProjection extends \Google\Model
{
  
  public $duration;
  
  public $kgCO2e;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  public function setKgCO2e($kgCO2e)
  {
    $this->kgCO2e = $kgCO2e;
  }
  public function getKgCO2e()
  {
    return $this->kgCO2e;
  }
}


class_alias(GoogleCloudRecommenderV1SustainabilityProjection::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1SustainabilityProjection');
