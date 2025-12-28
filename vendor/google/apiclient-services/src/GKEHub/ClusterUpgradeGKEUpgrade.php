<?php


namespace Google\Service\GKEHub;

class ClusterUpgradeGKEUpgrade extends \Google\Model
{
  
  public $name;
  
  public $version;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ClusterUpgradeGKEUpgrade::class, 'Google_Service_GKEHub_ClusterUpgradeGKEUpgrade');
