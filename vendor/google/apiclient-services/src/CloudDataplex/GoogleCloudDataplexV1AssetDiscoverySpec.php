<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1AssetDiscoverySpec extends \Google\Collection
{
  protected $collection_key = 'includePatterns';
  protected $csvOptionsType = GoogleCloudDataplexV1AssetDiscoverySpecCsvOptions::class;
  protected $csvOptionsDataType = '';
  
  public $enabled;
  
  public $excludePatterns;
  
  public $includePatterns;
  protected $jsonOptionsType = GoogleCloudDataplexV1AssetDiscoverySpecJsonOptions::class;
  protected $jsonOptionsDataType = '';
  
  public $schedule;

  
  public function setCsvOptions(GoogleCloudDataplexV1AssetDiscoverySpecCsvOptions $csvOptions)
  {
    $this->csvOptions = $csvOptions;
  }
  
  public function getCsvOptions()
  {
    return $this->csvOptions;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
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
  
  public function setJsonOptions(GoogleCloudDataplexV1AssetDiscoverySpecJsonOptions $jsonOptions)
  {
    $this->jsonOptions = $jsonOptions;
  }
  
  public function getJsonOptions()
  {
    return $this->jsonOptions;
  }
  
  public function setSchedule($schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
}


class_alias(GoogleCloudDataplexV1AssetDiscoverySpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1AssetDiscoverySpec');
