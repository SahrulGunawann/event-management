<?php


namespace Google\Service\CloudWorkstations;

class PrivateClusterConfig extends \Google\Collection
{
  protected $collection_key = 'allowedProjects';
  
  public $allowedProjects;
  
  public $clusterHostname;
  
  public $enablePrivateEndpoint;
  
  public $serviceAttachmentUri;

  
  public function setAllowedProjects($allowedProjects)
  {
    $this->allowedProjects = $allowedProjects;
  }
  
  public function getAllowedProjects()
  {
    return $this->allowedProjects;
  }
  
  public function setClusterHostname($clusterHostname)
  {
    $this->clusterHostname = $clusterHostname;
  }
  
  public function getClusterHostname()
  {
    return $this->clusterHostname;
  }
  
  public function setEnablePrivateEndpoint($enablePrivateEndpoint)
  {
    $this->enablePrivateEndpoint = $enablePrivateEndpoint;
  }
  
  public function getEnablePrivateEndpoint()
  {
    return $this->enablePrivateEndpoint;
  }
  
  public function setServiceAttachmentUri($serviceAttachmentUri)
  {
    $this->serviceAttachmentUri = $serviceAttachmentUri;
  }
  
  public function getServiceAttachmentUri()
  {
    return $this->serviceAttachmentUri;
  }
}


class_alias(PrivateClusterConfig::class, 'Google_Service_CloudWorkstations_PrivateClusterConfig');
