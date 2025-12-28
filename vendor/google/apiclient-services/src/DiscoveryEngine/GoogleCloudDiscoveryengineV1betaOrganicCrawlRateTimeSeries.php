<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaOrganicCrawlRateTimeSeries extends \Google\Model
{
  protected $googleOrganicCrawlRateType = GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries::class;
  protected $googleOrganicCrawlRateDataType = '';
  protected $vertexAiOrganicCrawlRateType = GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries::class;
  protected $vertexAiOrganicCrawlRateDataType = '';

  
  public function setGoogleOrganicCrawlRate(GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries $googleOrganicCrawlRate)
  {
    $this->googleOrganicCrawlRate = $googleOrganicCrawlRate;
  }
  
  public function getGoogleOrganicCrawlRate()
  {
    return $this->googleOrganicCrawlRate;
  }
  
  public function setVertexAiOrganicCrawlRate(GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries $vertexAiOrganicCrawlRate)
  {
    $this->vertexAiOrganicCrawlRate = $vertexAiOrganicCrawlRate;
  }
  
  public function getVertexAiOrganicCrawlRate()
  {
    return $this->vertexAiOrganicCrawlRate;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaOrganicCrawlRateTimeSeries::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaOrganicCrawlRateTimeSeries');
