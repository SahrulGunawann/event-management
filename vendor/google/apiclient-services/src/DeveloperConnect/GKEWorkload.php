<?php


namespace Google\Service\DeveloperConnect;

class GKEWorkload extends \Google\Model
{
  
  public $cluster;
  
  public $deployment;

  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setDeployment($deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
}


class_alias(GKEWorkload::class, 'Google_Service_DeveloperConnect_GKEWorkload');
