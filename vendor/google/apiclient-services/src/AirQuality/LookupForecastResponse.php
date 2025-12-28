<?php


namespace Google\Service\AirQuality;

class LookupForecastResponse extends \Google\Collection
{
  protected $collection_key = 'hourlyForecasts';
  protected $hourlyForecastsType = HourlyForecast::class;
  protected $hourlyForecastsDataType = 'array';
  
  public $nextPageToken;
  
  public $regionCode;

  
  public function setHourlyForecasts($hourlyForecasts)
  {
    $this->hourlyForecasts = $hourlyForecasts;
  }
  
  public function getHourlyForecasts()
  {
    return $this->hourlyForecasts;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(LookupForecastResponse::class, 'Google_Service_AirQuality_LookupForecastResponse');
