<?php


namespace Google\Service\CloudRun;

class RevisionSpec extends \Google\Collection
{
  protected $collection_key = 'volumes';
  
  public $containerConcurrency;
  protected $containersType = Container::class;
  protected $containersDataType = 'array';
  
  public $serviceAccountName;
  
  public $timeoutSeconds;
  protected $volumesType = Volume::class;
  protected $volumesDataType = 'array';

  
  public function setContainerConcurrency($containerConcurrency)
  {
    $this->containerConcurrency = $containerConcurrency;
  }
  
  public function getContainerConcurrency()
  {
    return $this->containerConcurrency;
  }
  
  public function setContainers($containers)
  {
    $this->containers = $containers;
  }
  
  public function getContainers()
  {
    return $this->containers;
  }
  
  public function setServiceAccountName($serviceAccountName)
  {
    $this->serviceAccountName = $serviceAccountName;
  }
  
  public function getServiceAccountName()
  {
    return $this->serviceAccountName;
  }
  
  public function setTimeoutSeconds($timeoutSeconds)
  {
    $this->timeoutSeconds = $timeoutSeconds;
  }
  
  public function getTimeoutSeconds()
  {
    return $this->timeoutSeconds;
  }
  
  public function setVolumes($volumes)
  {
    $this->volumes = $volumes;
  }
  
  public function getVolumes()
  {
    return $this->volumes;
  }
}


class_alias(RevisionSpec::class, 'Google_Service_CloudRun_RevisionSpec');
