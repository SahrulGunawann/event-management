<?php


namespace Google\Service\FirebaseAppHosting;

class Backend extends \Google\Collection
{
  
  public const SERVING_LOCALITY_SERVING_LOCALITY_UNSPECIFIED = 'SERVING_LOCALITY_UNSPECIFIED';
  
  public const SERVING_LOCALITY_REGIONAL_STRICT = 'REGIONAL_STRICT';
  
  public const SERVING_LOCALITY_GLOBAL_ACCESS = 'GLOBAL_ACCESS';
  protected $collection_key = 'managedResources';
  
  public $annotations;
  
  public $appId;
  protected $codebaseType = Codebase::class;
  protected $codebaseDataType = '';
  
  public $createTime;
  
  public $deleteTime;
  
  public $displayName;
  
  public $environment;
  
  public $etag;
  
  public $labels;
  protected $managedResourcesType = ManagedResource::class;
  protected $managedResourcesDataType = 'array';
  
  public $mode;
  
  public $name;
  
  public $reconciling;
  
  public $requestLogsDisabled;
  
  public $serviceAccount;
  
  public $servingLocality;
  
  public $uid;
  
  public $updateTime;
  
  public $uri;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setCodebase(Codebase $codebase)
  {
    $this->codebase = $codebase;
  }
  
  public function getCodebase()
  {
    return $this->codebase;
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
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setManagedResources($managedResources)
  {
    $this->managedResources = $managedResources;
  }
  
  public function getManagedResources()
  {
    return $this->managedResources;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setRequestLogsDisabled($requestLogsDisabled)
  {
    $this->requestLogsDisabled = $requestLogsDisabled;
  }
  
  public function getRequestLogsDisabled()
  {
    return $this->requestLogsDisabled;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setServingLocality($servingLocality)
  {
    $this->servingLocality = $servingLocality;
  }
  
  public function getServingLocality()
  {
    return $this->servingLocality;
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
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(Backend::class, 'Google_Service_FirebaseAppHosting_Backend');
