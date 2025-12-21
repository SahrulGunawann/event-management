<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataDiscoveryResult extends \Google\Model
{
  protected $bigqueryPublishingType = GoogleCloudDataplexV1DataDiscoveryResultBigQueryPublishing::class;
  protected $bigqueryPublishingDataType = '';
  protected $scanStatisticsType = GoogleCloudDataplexV1DataDiscoveryResultScanStatistics::class;
  protected $scanStatisticsDataType = '';

  
  public function setBigqueryPublishing(GoogleCloudDataplexV1DataDiscoveryResultBigQueryPublishing $bigqueryPublishing)
  {
    $this->bigqueryPublishing = $bigqueryPublishing;
  }
  
  public function getBigqueryPublishing()
  {
    return $this->bigqueryPublishing;
  }
  
  public function setScanStatistics(GoogleCloudDataplexV1DataDiscoveryResultScanStatistics $scanStatistics)
  {
    $this->scanStatistics = $scanStatistics;
  }
  
  public function getScanStatistics()
  {
    return $this->scanStatistics;
  }
}


class_alias(GoogleCloudDataplexV1DataDiscoveryResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataDiscoveryResult');
