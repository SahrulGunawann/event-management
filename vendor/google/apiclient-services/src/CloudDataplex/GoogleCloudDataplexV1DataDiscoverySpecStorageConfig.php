<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataDiscoverySpecStorageConfig extends \Google\Collection
{
  protected $collection_key = 'includePatterns';
  protected $csvOptionsType = GoogleCloudDataplexV1DataDiscoverySpecStorageConfigCsvOptions::class;
  protected $csvOptionsDataType = '';
  
  public $excludePatterns;
  
  public $includePatterns;
  protected $jsonOptionsType = GoogleCloudDataplexV1DataDiscoverySpecStorageConfigJsonOptions::class;
  protected $jsonOptionsDataType = '';

  
  public function setCsvOptions(GoogleCloudDataplexV1DataDiscoverySpecStorageConfigCsvOptions $csvOptions)
  {
    $this->csvOptions = $csvOptions;
  }
  
  public function getCsvOptions()
  {
    return $this->csvOptions;
  }
  
  public function setExcludePatterns($excludePatterns)
  {
    $this->excludePatterns = $excludePatterns;
  }
  
  public function getExcludePatterns()
  {
    return $this->excludePatterns;
  }
  
  public function setIncludePatterns($includePatterns)
  {
    $this->includePatterns = $includePatterns;
  }
  
  public function getIncludePatterns()
  {
    return $this->includePatterns;
  }
  
  public function setJsonOptions(GoogleCloudDataplexV1DataDiscoverySpecStorageConfigJsonOptions $jsonOptions)
  {
    $this->jsonOptions = $jsonOptions;
  }
  
  public function getJsonOptions()
  {
    return $this->jsonOptions;
  }
}


class_alias(GoogleCloudDataplexV1DataDiscoverySpecStorageConfig::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataDiscoverySpecStorageConfig');
