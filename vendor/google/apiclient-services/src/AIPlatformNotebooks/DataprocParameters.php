<?php


namespace Google\Service\AIPlatformNotebooks;

class DataprocParameters extends \Google\Model
{
  
  public $cluster;

  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
}


class_alias(DataprocParameters::class, 'Google_Service_AIPlatformNotebooks_DataprocParameters');
