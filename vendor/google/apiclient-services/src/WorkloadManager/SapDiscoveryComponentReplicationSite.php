<?php


namespace Google\Service\WorkloadManager;

class SapDiscoveryComponentReplicationSite extends \Google\Model
{
  protected $componentType = SapDiscoveryComponent::class;
  protected $componentDataType = '';
  
  public $sourceSite;

  
  public function setComponent(SapDiscoveryComponent $component)
  {
    $this->component = $component;
  }
  
  public function getComponent()
  {
    return $this->component;
  }
  
  public function setSourceSite($sourceSite)
  {
    $this->sourceSite = $sourceSite;
  }
  
  public function getSourceSite()
  {
    return $this->sourceSite;
  }
}


class_alias(SapDiscoveryComponentReplicationSite::class, 'Google_Service_WorkloadManager_SapDiscoveryComponentReplicationSite');
