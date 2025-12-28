<?php


namespace Google\Service\DeveloperConnect;

class InsightsConfig extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_COMPLETE = 'COMPLETE';
  
  public const STATE_ERROR = 'ERROR';
  protected $collection_key = 'runtimeConfigs';
  
  public $annotations;
  
  public $appHubApplication;
  protected $artifactConfigsType = ArtifactConfig::class;
  protected $artifactConfigsDataType = 'array';
  
  public $createTime;
  protected $errorsType = Status::class;
  protected $errorsDataType = 'array';
  
  public $labels;
  
  public $name;
  protected $projectsType = Projects::class;
  protected $projectsDataType = '';
  
  public $reconciling;
  protected $runtimeConfigsType = RuntimeConfig::class;
  protected $runtimeConfigsDataType = 'array';
  
  public $state;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setAppHubApplication($appHubApplication)
  {
    $this->appHubApplication = $appHubApplication;
  }
  
  public function getAppHubApplication()
  {
    return $this->appHubApplication;
  }
  
  public function setArtifactConfigs($artifactConfigs)
  {
    $this->artifactConfigs = $artifactConfigs;
  }
  
  public function getArtifactConfigs()
  {
    return $this->artifactConfigs;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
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
  
  public function setProjects(Projects $projects)
  {
    $this->projects = $projects;
  }
  
  public function getProjects()
  {
    return $this->projects;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setRuntimeConfigs($runtimeConfigs)
  {
    $this->runtimeConfigs = $runtimeConfigs;
  }
  
  public function getRuntimeConfigs()
  {
    return $this->runtimeConfigs;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(InsightsConfig::class, 'Google_Service_DeveloperConnect_InsightsConfig');
