<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2RevisionTemplate extends \Google\Collection
{
  protected $collection_key = 'volumes';
  
  public $annotations;
  
  public $confidential;
  
  public $containerConcurrency;
  protected $containersType = GoogleCloudRunOpV2Container::class;
  protected $containersDataType = 'array';
  
  public $encryptionKey;
  
  public $executionEnvironment;
  
  public $labels;
  
  public $revision;
  protected $scalingType = GoogleCloudRunOpV2RevisionScaling::class;
  protected $scalingDataType = '';
  
  public $serviceAccount;
  
  public $timeout;
  protected $volumesType = GoogleCloudRunOpV2Volume::class;
  protected $volumesDataType = 'array';
  protected $vpcAccessType = GoogleCloudRunOpV2VpcAccess::class;
  protected $vpcAccessDataType = '';

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setConfidential($confidential)
  {
    $this->confidential = $confidential;
  }
  
  public function getConfidential()
  {
    return $this->confidential;
  }
  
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
  
  public function setEncryptionKey($encryptionKey)
  {
    $this->encryptionKey = $encryptionKey;
  }
  
  public function getEncryptionKey()
  {
    return $this->encryptionKey;
  }
  
  public function setExecutionEnvironment($executionEnvironment)
  {
    $this->executionEnvironment = $executionEnvironment;
  }
  
  public function getExecutionEnvironment()
  {
    return $this->executionEnvironment;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
  
  public function setScaling(GoogleCloudRunOpV2RevisionScaling $scaling)
  {
    $this->scaling = $scaling;
  }
  
  public function getScaling()
  {
    return $this->scaling;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
  
  public function setVolumes($volumes)
  {
    $this->volumes = $volumes;
  }
  
  public function getVolumes()
  {
    return $this->volumes;
  }
  
  public function setVpcAccess(GoogleCloudRunOpV2VpcAccess $vpcAccess)
  {
    $this->vpcAccess = $vpcAccess;
  }
  
  public function getVpcAccess()
  {
    return $this->vpcAccess;
  }
}


class_alias(GoogleCloudRunOpV2RevisionTemplate::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2RevisionTemplate');
