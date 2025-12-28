<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaOrganicCrawlRateTimeSeries extends \Google\Model
{
  protected $googleOrganicCrawlRateType = GoogleCloudDiscoveryengineV1alphaCrawlRateTimeSeries::class;
  protected $googleOrganicCrawlRateDataType = '';
  protected $vertexAiOrganicCrawlRateType = GoogleCloudDiscoveryengineV1alphaCrawlRateTimeSeries::class;
  protected $vertexAiOrganicCrawlRateDataType = '';

  
  public function setGoogleOrganicCrawlRate(GoogleCloudDiscoveryengineV1alphaCrawlRateTimeSeries $googleOrganicCrawlRate)
  {
    $this->googleOrganicCrawlRate = $googleOrganicCrawlRate;
  }
  
  public function getGoogleOrganicCrawlRate()
  {
    return $this->googleOrganicCrawlRate;
  }
  
  public function setVertexAiOrganicCrawlRate(GoogleCloudDiscoveryengineV1alphaCrawlRateTimeSeries $vertexAiOrganicCrawlRate)
  {
    $this->vertexAiOrganicCrawlRate = $vertexAiOrganicCrawlRate;
  }
  
  public function getVertexAiOrganicCrawlRate()
  {
    return $this->vertexAiOrganicCrawlRate;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaOrganicCrawlRateTimeSeries::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaOrganicCrawlRateTimeSeries');
