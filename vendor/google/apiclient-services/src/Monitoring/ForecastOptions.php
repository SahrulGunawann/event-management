<?php


namespace Google\Service\Monitoring;

class ForecastOptions extends \Google\Model
{
  
  public $forecastHorizon;

  
  public function setForecastHorizon($forecastHorizon)
  {
    $this->forecastHorizon = $forecastHorizon;
  }
  
  public function getForecastHorizon()
  {
    return $this->forecastHorizon;
  }
}


class_alias(ForecastOptions::class, 'Google_Service_Monitoring_ForecastOptions');
