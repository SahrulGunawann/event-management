<?php


namespace Google\Service\Dataproc;

class PeripheralsConfig extends \Google\Model
{
  
  public $metastoreService;
  protected $sparkHistoryServerConfigType = SparkHistoryServerConfig::class;
  protected $sparkHistoryServerConfigDataType = '';

  
  public function setMetastoreService($metastoreService)
  {
    $this->metastoreService = $metastoreService;
  }
  
  public function getMetastoreService()
  {
    return $this->metastoreService;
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


class_alias(PeripheralsConfig::class, 'Google_Service_Dataproc_PeripheralsConfig');
