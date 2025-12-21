<?php


namespace Google\Service\AirQuality;

class LookupCurrentConditionsResponse extends \Google\Collection
{
  protected $collection_key = 'pollutants';
  
  public $dateTime;
  protected $healthRecommendationsType = HealthRecommendations::class;
  protected $healthRecommendationsDataType = '';
  protected $indexesType = AirQualityIndex::class;
  protected $indexesDataType = 'array';
  protected $pollutantsType = Pollutant::class;
  protected $pollutantsDataType = 'array';
  
  public $regionCode;

  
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
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(LookupCurrentConditionsResponse::class, 'Google_Service_AirQuality_LookupCurrentConditionsResponse');
