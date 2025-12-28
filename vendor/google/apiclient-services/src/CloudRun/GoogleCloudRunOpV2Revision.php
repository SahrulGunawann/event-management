<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2Revision extends \Google\Collection
{
  protected $collection_key = 'volumes';
  
  public $annotations;
  protected $conditionsType = GoogleCloudRunOpV2Condition::class;
  protected $conditionsDataType = 'array';
  
  public $confidential;
  
  public $containerConcurrency;
  protected $containersType = GoogleCloudRunOpV2Container::class;
  protected $containersDataType = 'array';
  
  public $createTime;
  
  public $deleteTime;
  
  public $encryptionKey;
  
  public $etag;
  
  public $executionEnvironment;
  
  public $expireTime;
  
  public $generation;
  
  public $labels;
  
  public $launchStage;
  
  public $logUri;
  
  public $name;
  
  public $observedGeneration;
  
  public $reconciling;
  protected $scalingType = GoogleCloudRunOpV2RevisionScaling::class;
  protected $scalingDataType = '';
  
  public $service;
  
  public $serviceAccount;
  
  public $timeout;
  
  public $uid;
  
  public $updateTime;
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
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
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
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setEncryptionKey($encryptionKey)
  {
    $this->encryptionKey = $encryptionKey;
  }
  
  public function getEncryptionKey()
  {
    return $this->encryptionKey;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExecutionEnvironment($executionEnvironment)
  {
    $this->executionEnvironment = $executionEnvironment;
  }
  
  public function getExecutionEnvironment()
  {
    return $this->executionEnvironment;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setGeneration($generation)
  {
    $this->generation = $generation;
  }
  
  public function getGeneration()
  {
    return $this->generation;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLaunchStage($launchStage)
  {
    $this->launchStage = $launchStage;
  }
  
  public function getLaunchStage()
  {
    return $this->launchStage;
  }
  
  public function setLogUri($logUri)
  {
    $this->logUri = $logUri;
  }
  
  public function getLogUri()
  {
    return $this->logUri;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObservedGeneration($observedGeneration)
  {
    $this->observedGeneration = $observedGeneration;
  }
  
  public function getObservedGeneration()
  {
    return $this->observedGeneration;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setScaling(GoogleCloudRunOpV2RevisionScaling $scaling)
  {
    $this->scaling = $scaling;
  }
  
  public function getScaling()
  {
    return $this->scaling;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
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
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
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


class_alias(GoogleCloudRunOpV2Revision::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2Revision');
