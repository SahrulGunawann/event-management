<?php


namespace Google\Service\GKEOnPrem;

class EnrollBareMetalClusterRequest extends \Google\Model
{
  
  public $adminClusterMembership;
  
  public $bareMetalClusterId;
  
  public $localName;
  
  public $localNamespace;

  
  public function setAdminClusterMembership($adminClusterMembership)
  {
    $this->adminClusterMembership = $adminClusterMembership;
  }
  
  public function getAdminClusterMembership()
  {
    return $this->adminClusterMembership;
  }
  
  public function setBareMetalClusterId($bareMetalClusterId)
  {
    $this->bareMetalClusterId = $bareMetalClusterId;
  }
  
  public function getBareMetalClusterId()
  {
    return $this->bareMetalClusterId;
  }
  
  public function setLocalName($localName)
  {
    $this->localName = $localName;
  }
  
  public function getLocalName()
  {
    return $this->localName;
  }
  
  public function setLocalNamespace($localNamespace)
  {
    $this->localNamespace = $localNamespace;
  }
  
  public function getLocalNamespace()
  {
    return $this->localNamespace;
  }
}


class_alias(EnrollBareMetalClusterRequest::class, 'Google_Service_GKEOnPrem_EnrollBareMetalClusterRequest');
