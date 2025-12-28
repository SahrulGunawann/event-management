<?php


namespace Google\Service\Dataproc;

class MetastoreConfig extends \Google\Model
{
  
  public $dataprocMetastoreService;

  
  public function setDataprocMetastoreService($dataprocMetastoreService)
  {
    $this->dataprocMetastoreService = $dataprocMetastoreService;
  }
  
  public function getDataprocMetastoreService()
  {
    return $this->dataprocMetastoreService;
  }
}


class_alias(MetastoreConfig::class, 'Google_Service_Dataproc_MetastoreConfig');
