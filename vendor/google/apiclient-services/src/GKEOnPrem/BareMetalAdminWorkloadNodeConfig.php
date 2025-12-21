<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminWorkloadNodeConfig extends \Google\Model
{
  
  public $maxPodsPerNode;

  
  public function setMaxPodsPerNode($maxPodsPerNode)
  {
    $this->maxPodsPerNode = $maxPodsPerNode;
  }
  
  public function getMaxPodsPerNode()
  {
    return $this->maxPodsPerNode;
  }
}


class_alias(BareMetalAdminWorkloadNodeConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminWorkloadNodeConfig');
