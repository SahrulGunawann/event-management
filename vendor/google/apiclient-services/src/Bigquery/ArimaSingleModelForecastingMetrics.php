<?php


namespace Google\Service\Bigquery;

class ArimaSingleModelForecastingMetrics extends \Google\Collection
{
  protected $collection_key = 'timeSeriesIds';
  protected $arimaFittingMetricsType = ArimaFittingMetrics::class;
  protected $arimaFittingMetricsDataType = '';
  
  public $hasDrift;
  
  public $hasHolidayEffect;
  
  public $hasSpikesAndDips;
  
  public $hasStepChanges;
  protected $nonSeasonalOrderType = ArimaOrder::class;
  protected $nonSeasonalOrderDataType = '';
  
  public $seasonalPeriods;
  
  public $timeSeriesId;
  
  public $timeSeriesIds;

  
  public function setArimaFittingMetrics(ArimaFittingMetrics $arimaFittingMetrics)
  {
    $this->arimaFittingMetrics = $arimaFittingMetrics;
  }
  
  public function getArimaFittingMetrics()
  {
    return $this->arimaFittingMetrics;
  }
  
  public function setHasDrift($hasDrift)
  {
    $this->hasDrift = $hasDrift;
  }
  
  public function getHasDrift()
  {
    return $this->hasDrift;
  }
  
  public function setHasHolidayEffect($hasHolidayEffect)
  {
    $this->hasHolidayEffect = $hasHolidayEffect;
  }
  
  public function getHasHolidayEffect()
  {
    return $this->hasHolidayEffect;
  }
  
  public function setHasSpikesAndDips($hasSpikesAndDips)
  {
    $this->hasSpikesAndDips = $hasSpikesAndDips;
  }
  
  public function getHasSpikesAndDips()
  {
    return $this->hasSpikesAndDips;
  }
  
  public function setHasStepChanges($hasStepChanges)
  {
    $this->hasStepChanges = $hasStepChanges;
  }
  
  public function getHasStepChanges()
  {
    return $this->hasStepChanges;
  }
  
  public function setNonSeasonalOrder(ArimaOrder $nonSeasonalOrder)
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
  
  public function setTimeSeriesIds($timeSeriesIds)
  {
    $this->timeSeriesIds = $timeSeriesIds;
  }
  
  public function getTimeSeriesIds()
  {
    return $this->timeSeriesIds;
  }
}


class_alias(ArimaSingleModelForecastingMetrics::class, 'Google_Service_Bigquery_ArimaSingleModelForecastingMetrics');
