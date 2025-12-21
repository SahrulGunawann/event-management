<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2Service extends \Google\Collection
{
  protected $collection_key = 'trafficStatuses';
  
  public $annotations;
  protected $binaryAuthorizationType = GoogleCloudRunOpV2BinaryAuthorization::class;
  protected $binaryAuthorizationDataType = '';
  
  public $client;
  
  public $clientVersion;
  protected $conditionsType = GoogleCloudRunOpV2Condition::class;
  protected $conditionsDataType = 'array';
  
  public $createTime;
  
  public $creator;
  
  public $deleteTime;
  
  public $description;
  
  public $etag;
  
  public $expireTime;
  
  public $generation;
  
  public $ingress;
  
  public $labels;
  
  public $lastModifier;
  
  public $latestCreatedRevision;
  
  public $latestReadyRevision;
  
  public $launchStage;
  
  public $name;
  
  public $observedGeneration;
  
  public $reconciling;
  protected $templateType = GoogleCloudRunOpV2RevisionTemplate::class;
  protected $templateDataType = '';
  protected $terminalConditionType = GoogleCloudRunOpV2Condition::class;
  protected $terminalConditionDataType = '';
  protected $trafficType = GoogleCloudRunOpV2TrafficTarget::class;
  protected $trafficDataType = 'array';
  protected $trafficStatusesType = GoogleCloudRunOpV2TrafficTargetStatus::class;
  protected $trafficStatusesDataType = 'array';
  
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
  
  public function setBinaryAuthorization(GoogleCloudRunOpV2BinaryAuthorization $binaryAuthorization)
  {
    $this->binaryAuthorization = $binaryAuthorization;
  }
  
  public function getBinaryAuthorization()
  {
    return $this->binaryAuthorization;
  }
  
  public function setClient($client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
  
  public function setClientVersion($clientVersion)
  {
    $this->clientVersion = $clientVersion;
  }
  
  public function getClientVersion()
  {
    return $this->clientVersion;
  }
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreator($creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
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
  
  public function setIngress($ingress)
  {
    $this->ingress = $ingress;
  }
  
  public function getIngress()
  {
    return $this->ingress;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLastModifier($lastModifier)
  {
    $this->lastModifier = $lastModifier;
  }
  
  public function getLastModifier()
  {
    return $this->lastModifier;
  }
  
  public function setLatestCreatedRevision($latestCreatedRevision)
  {
    $this->latestCreatedRevision = $latestCreatedRevision;
  }
  
  public function getLatestCreatedRevision()
  {
    return $this->latestCreatedRevision;
  }
  
  public function setLatestReadyRevision($latestReadyRevision)
  {
    $this->latestReadyRevision = $latestReadyRevision;
  }
  
  public function getLatestReadyRevision()
  {
    return $this->latestReadyRevision;
  }
  
  public function setLaunchStage($launchStage)
  {
    $this->launchStage = $launchStage;
  }
  
  public function getLaunchStage()
  {
    return $this->launchStage;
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
  
  public function setTemplate(GoogleCloudRunOpV2RevisionTemplate $template)
  {
    $this->template = $template;
  }
  
  public function getTemplate()
  {
    return $this->template;
  }
  
  public function setTerminalCondition(GoogleCloudRunOpV2Condition $terminalCondition)
  {
    $this->terminalCondition = $terminalCondition;
  }
  
  public function getTerminalCondition()
  {
    return $this->terminalCondition;
  }
  
  public function setTraffic($traffic)
  {
    $this->traffic = $traffic;
  }
  
  public function getTraffic()
  {
    return $this->traffic;
  }
  
  public function setTrafficStatuses($trafficStatuses)
  {
    $this->trafficStatuses = $trafficStatuses;
  }
  
  public function getTrafficStatuses()
  {
    return $this->trafficStatuses;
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


class_alias(GoogleCloudRunOpV2Service::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2Service');
