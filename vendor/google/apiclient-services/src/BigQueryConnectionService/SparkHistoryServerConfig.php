<?php


namespace Google\Service\BigQueryConnectionService;

class SparkHistoryServerConfig extends \Google\Model
{
  
  public $dataprocCluster;

  
  public function setDataprocCluster($dataprocCluster)
  {
    $this->dataprocCluster = $dataprocCluster;
  }
  
  public function getDataprocCluster()
  {
    return $this->dataprocCluster;
  }
}


class_alias(SparkHistoryServerConfig::class, 'Google_Service_BigQueryConnectionService_SparkHistoryServerConfig');
