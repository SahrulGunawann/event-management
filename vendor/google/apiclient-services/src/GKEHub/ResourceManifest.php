<?php


namespace Google\Service\GKEHub;

class ResourceManifest extends \Google\Model
{
  
  public $clusterScoped;
  
  public $manifest;

  
  public function setClusterScoped($clusterScoped)
  {
    $this->clusterScoped = $clusterScoped;
  }
  
  public function getClusterScoped()
  {
    return $this->clusterScoped;
  }
  
  public function setManifest($manifest)
  {
    $this->manifest = $manifest;
  }
  
  public function getManifest()
  {
    return $this->manifest;
  }
}


class_alias(ResourceManifest::class, 'Google_Service_GKEHub_ResourceManifest');
