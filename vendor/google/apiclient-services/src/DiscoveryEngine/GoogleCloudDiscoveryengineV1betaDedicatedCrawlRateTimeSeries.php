<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaDedicatedCrawlRateTimeSeries extends \Google\Model
{
  protected $autoRefreshCrawlErrorRateType = GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries::class;
  protected $autoRefreshCrawlErrorRateDataType = '';
  protected $autoRefreshCrawlRateType = GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries::class;
  protected $autoRefreshCrawlRateDataType = '';
  protected $userTriggeredCrawlErrorRateType = GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries::class;
  protected $userTriggeredCrawlErrorRateDataType = '';
  protected $userTriggeredCrawlRateType = GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries::class;
  protected $userTriggeredCrawlRateDataType = '';

  
  public function setAutoRefreshCrawlErrorRate(GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries $autoRefreshCrawlErrorRate)
  {
    $this->autoRefreshCrawlErrorRate = $autoRefreshCrawlErrorRate;
  }
  
  public function getAutoRefreshCrawlErrorRate()
  {
    return $this->autoRefreshCrawlErrorRate;
  }
  
  public function setAutoRefreshCrawlRate(GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries $autoRefreshCrawlRate)
  {
    $this->autoRefreshCrawlRate = $autoRefreshCrawlRate;
  }
  
  public function getAutoRefreshCrawlRate()
  {
    return $this->autoRefreshCrawlRate;
  }
  
  public function setUserTriggeredCrawlErrorRate(GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries $userTriggeredCrawlErrorRate)
  {
    $this->userTriggeredCrawlErrorRate = $userTriggeredCrawlErrorRate;
  }
  
  public function getUserTriggeredCrawlErrorRate()
  {
    return $this->userTriggeredCrawlErrorRate;
  }
  
  public function setUserTriggeredCrawlRate(GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries $userTriggeredCrawlRate)
  {
    $this->userTriggeredCrawlRate = $userTriggeredCrawlRate;
  }
  
  public function getUserTriggeredCrawlRate()
  {
    return $this->userTriggeredCrawlRate;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaDedicatedCrawlRateTimeSeries::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaDedicatedCrawlRateTimeSeries');
