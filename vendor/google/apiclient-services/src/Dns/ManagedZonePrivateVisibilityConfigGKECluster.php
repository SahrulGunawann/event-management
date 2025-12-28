<?php


namespace Google\Service\Dns;

class ManagedZonePrivateVisibilityConfigGKECluster extends \Google\Model
{
  
  public $gkeClusterName;
  
  public $kind;

  
  public function setGkeClusterName($gkeClusterName)
  {
    $this->gkeClusterName = $gkeClusterName;
  }
  
  public function getGkeClusterName()
  {
    return $this->gkeClusterName;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(ManagedZonePrivateVisibilityConfigGKECluster::class, 'Google_Service_Dns_ManagedZonePrivateVisibilityConfigGKECluster');
