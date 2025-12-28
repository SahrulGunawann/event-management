<?php


namespace Google\Service\BigQueryConnectionService;

class SparkProperties extends \Google\Model
{
  protected $metastoreServiceConfigType = MetastoreServiceConfig::class;
  protected $metastoreServiceConfigDataType = '';
  
  public $serviceAccountId;
  protected $sparkHistoryServerConfigType = SparkHistoryServerConfig::class;
  protected $sparkHistoryServerConfigDataType = '';

  
  public function setMetastoreServiceConfig(MetastoreServiceConfig $metastoreServiceConfig)
  {
    $this->metastoreServiceConfig = $metastoreServiceConfig;
  }
  
  public function getMetastoreServiceConfig()
  {
    return $this->metastoreServiceConfig;
  }
  
  public function setServiceAccountId($serviceAccountId)
  {
    $this->serviceAccountId = $serviceAccountId;
  }
  
  public function getServiceAccountId()
  {
    return $this->serviceAccountId;
  }
  
  public function setSparkHistoryServerConfig(SparkHistoryServerConfig $sparkHistoryServerConfig)
  {
    $this->sparkHistoryServerConfig = $sparkHistoryServerConfig;
  }
  
  public function getSparkHistoryServerConfig()
  {
    return $this->sparkHistoryServerConfig;
  }
}


class_alias(SparkProperties::class, 'Google_Service_BigQueryConnectionService_SparkProperties');
