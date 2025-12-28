<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataDiscoverySpec extends \Google\Model
{
  protected $bigqueryPublishingConfigType = GoogleCloudDataplexV1DataDiscoverySpecBigQueryPublishingConfig::class;
  protected $bigqueryPublishingConfigDataType = '';
  protected $storageConfigType = GoogleCloudDataplexV1DataDiscoverySpecStorageConfig::class;
  protected $storageConfigDataType = '';

  
  public function setBigqueryPublishingConfig(GoogleCloudDataplexV1DataDiscoverySpecBigQueryPublishingConfig $bigqueryPublishingConfig)
  {
    $this->bigqueryPublishingConfig = $bigqueryPublishingConfig;
  }
  
  public function getBigqueryPublishingConfig()
  {
    return $this->bigqueryPublishingConfig;
  }
  
  public function setStorageConfig(GoogleCloudDataplexV1DataDiscoverySpecStorageConfig $storageConfig)
  {
    $this->storageConfig = $storageConfig;
  }
  
  public function getStorageConfig()
  {
    return $this->storageConfig;
  }
}


class_alias(GoogleCloudDataplexV1DataDiscoverySpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataDiscoverySpec');
