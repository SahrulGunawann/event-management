<?php


namespace Google\Service\OSConfig;

class GoogleCloudOsconfigV2PolicyOrchestrator extends \Google\Model
{
  
  public $action;
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $labels;
  
  public $name;
  protected $orchestratedResourceType = GoogleCloudOsconfigV2OrchestratedResource::class;
  protected $orchestratedResourceDataType = '';
  protected $orchestrationScopeType = GoogleCloudOsconfigV2OrchestrationScope::class;
  protected $orchestrationScopeDataType = '';
  protected $orchestrationStateType = GoogleCloudOsconfigV2PolicyOrchestratorOrchestrationState::class;
  protected $orchestrationStateDataType = '';
  
  public $reconciling;
  
  public $state;
  
  public $updateTime;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrchestratedResource(GoogleCloudOsconfigV2OrchestratedResource $orchestratedResource)
  {
    $this->orchestratedResource = $orchestratedResource;
  }
  
  public function getOrchestratedResource()
  {
    return $this->orchestratedResource;
  }
  
  public function setOrchestrationScope(GoogleCloudOsconfigV2OrchestrationScope $orchestrationScope)
  {
    $this->orchestrationScope = $orchestrationScope;
  }
  
  public function getOrchestrationScope()
  {
    return $this->orchestrationScope;
  }
  
  public function setOrchestrationState(GoogleCloudOsconfigV2PolicyOrchestratorOrchestrationState $orchestrationState)
  {
    $this->orchestrationState = $orchestrationState;
  }
  
  public function getOrchestrationState()
  {
    return $this->orchestrationState;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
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


class_alias(GoogleCloudOsconfigV2PolicyOrchestrator::class, 'Google_Service_OSConfig_GoogleCloudOsconfigV2PolicyOrchestrator');
