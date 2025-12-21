<?php


namespace Google\Service\Bigquery;

class ArimaForecastingMetrics extends \Google\Collection
{
  protected $collection_key = 'timeSeriesId';
  protected $arimaFittingMetricsType = ArimaFittingMetrics::class;
  protected $arimaFittingMetricsDataType = 'array';
  protected $arimaSingleModelForecastingMetricsType = ArimaSingleModelForecastingMetrics::class;
  protected $arimaSingleModelForecastingMetricsDataType = 'array';
  
  public $hasDrift;
  protected $nonSeasonalOrderType = ArimaOrder::class;
  protected $nonSeasonalOrderDataType = 'array';
  
  public $seasonalPeriods;
  
  public $timeSeriesId;

  
  public function setArimaFittingMetrics($arimaFittingMetrics)
  {
    $this->arimaFittingMetrics = $arimaFittingMetrics;
  }
  
  public function getArimaFittingMetrics()
  {
    return $this->arimaFittingMetrics;
  }
  
  public function setArimaSingleModelForecastingMetrics($arimaSingleModelForecastingMetrics)
  {
    $this->arimaSingleModelForecastingMetrics = $arimaSingleModelForecastingMetrics;
  }
  
  public function getArimaSingleModelForecastingMetrics()
  {
    return $this->arimaSingleModelForecastingMetrics;
  }
  
  public function setHasDrift($hasDrift)
  {
    $this->hasDrift = $hasDrift;
  }
  
  public function getHasDrift()
  {
    return $this->hasDrift;
  }
  
  public function setNonSeasonalOrder($nonSeasonalOrder)
  {
    $this->nonSeasonalOrder = $nonSeasonalOrder;
  }
  
  public function getNonSeasonalOrder()
  {
    return $this->nonSeasonalOrder;
  }
  
  public function setSeasonalPeriods($seasonalPeriods)
  {
    $this->seasonalPeriods = $seasonalPeriods;
  }
  
  public function getSeasonalPeriods()
  {
    return $this->seasonalPeriods;
  }
  
  public function setTimeSeriesId($timeSeriesId)
  {
    $this->timeSeriesId = $timeSeriesId;
  }
  
  public function getTimeSeriesId()
  {
    return $this->timeSeriesId;
  }
}


class_alias(ArimaForecastingMetrics::class, 'Google_Service_Bigquery_ArimaForecastingMetrics');
