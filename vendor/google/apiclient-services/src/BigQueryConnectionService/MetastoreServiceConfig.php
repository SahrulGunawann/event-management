<?php


namespace Google\Service\BigQueryConnectionService;

class MetastoreServiceConfig extends \Google\Model
{
  
  public $metastoreService;

  
  public function setMetastoreService($metastoreService)
  {
    $this->metastoreService = $metastoreService;
  }
  
  public function getMetastoreService()
  {
    return $this->metastoreService;
  }
}


class_alias(MetastoreServiceConfig::class, 'Google_Service_BigQueryConnectionService_MetastoreServiceConfig');
