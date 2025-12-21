<?php


namespace Google\Service\AirQuality;

class HourlyForecast extends \Google\Collection
{
  protected $collection_key = 'pollutants';
  
  public $dateTime;
  protected $healthRecommendationsType = HealthRecommendations::class;
  protected $healthRecommendationsDataType = '';
  protected $indexesType = AirQualityIndex::class;
  protected $indexesDataType = 'array';
  protected $pollutantsType = Pollutant::class;
  protected $pollutantsDataType = 'array';

  
  public function setDateTime($dateTime)
  {
    $this->dateTime = $dateTime;
  }
  
  public function getDateTime()
  {
    return $this->dateTime;
  }
  
  public function setHealthRecommendations(HealthRecommendations $healthRecommendations)
  {
    $this->healthRecommendations = $healthRecommendations;
  }
  
  public function getHealthRecommendations()
  {
    return $this->healthRecommendations;
  }
  
  public function setIndexes($indexes)
  {
    $this->indexes = $indexes;
  }
  
  public function getIndexes()
  {
    return $this->indexes;
  }
  
  public function setPollutants($pollutants)
  {
    $this->pollutants = $pollutants;
  }
  
  public function getPollutants()
  {
    return $this->pollutants;
  }
}


class_alias(HourlyForecast::class, 'Google_Service_AirQuality_HourlyForecast');
