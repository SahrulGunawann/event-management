<?php


namespace Google\Service\FirebaseAppHosting;

class Build extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_BUILDING = 'BUILDING';
  
  public const STATE_BUILT = 'BUILT';
  
  public const STATE_DEPLOYING = 'DEPLOYING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'errors';
  
  public $annotations;
  
  public $buildLogsUri;
  protected $configType = Config::class;
  protected $configDataType = '';
  
  public $createTime;
  
  public $deleteTime;
  
  public $displayName;
  
  public $environment;
  protected $errorsType = Error::class;
  protected $errorsDataType = 'array';
  
  public $etag;
  
  public $image;
  
  public $labels;
  
  public $name;
  
  public $reconciling;
  protected $sourceType = BuildSource::class;
  protected $sourceDataType = '';
  
  public $state;
  
  public $uid;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setBuildLogsUri($buildLogsUri)
  {
    $this->buildLogsUri = $buildLogsUri;
  }
  
  public function getBuildLogsUri()
  {
    return $this->buildLogsUri;
  }
  
  public function setConfig(Config $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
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
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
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
  
  public function setSource(BuildSource $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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
}


class_alias(Build::class, 'Google_Service_FirebaseAppHosting_Build');
