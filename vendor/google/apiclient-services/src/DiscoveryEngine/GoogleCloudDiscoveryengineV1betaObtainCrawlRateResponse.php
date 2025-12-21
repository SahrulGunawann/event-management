<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaObtainCrawlRateResponse extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  protected $dedicatedCrawlRateTimeSeriesType = GoogleCloudDiscoveryengineV1betaDedicatedCrawlRateTimeSeries::class;
  protected $dedicatedCrawlRateTimeSeriesDataType = '';
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  protected $organicCrawlRateTimeSeriesType = GoogleCloudDiscoveryengineV1betaOrganicCrawlRateTimeSeries::class;
  protected $organicCrawlRateTimeSeriesDataType = '';
  
  public $state;

  
  public function setDedicatedCrawlRateTimeSeries(GoogleCloudDiscoveryengineV1betaDedicatedCrawlRateTimeSeries $dedicatedCrawlRateTimeSeries)
  {
    $this->dedicatedCrawlRateTimeSeries = $dedicatedCrawlRateTimeSeries;
  }
  
  public function getDedicatedCrawlRateTimeSeries()
  {
    return $this->dedicatedCrawlRateTimeSeries;
  }
  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setOrganicCrawlRateTimeSeries(GoogleCloudDiscoveryengineV1betaOrganicCrawlRateTimeSeries $organicCrawlRateTimeSeries)
  {
    $this->organicCrawlRateTimeSeries = $organicCrawlRateTimeSeries;
  }
  
  public function getOrganicCrawlRateTimeSeries()
  {
    return $this->organicCrawlRateTimeSeries;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaObtainCrawlRateResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaObtainCrawlRateResponse');
