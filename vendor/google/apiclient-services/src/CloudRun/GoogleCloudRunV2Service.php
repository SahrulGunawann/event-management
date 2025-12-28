<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2Service extends \Google\Collection
{
  
  public const INGRESS_INGRESS_TRAFFIC_UNSPECIFIED = 'INGRESS_TRAFFIC_UNSPECIFIED';
  
  public const INGRESS_INGRESS_TRAFFIC_ALL = 'INGRESS_TRAFFIC_ALL';
  
  public const INGRESS_INGRESS_TRAFFIC_INTERNAL_ONLY = 'INGRESS_TRAFFIC_INTERNAL_ONLY';
  
  public const INGRESS_INGRESS_TRAFFIC_INTERNAL_LOAD_BALANCER = 'INGRESS_TRAFFIC_INTERNAL_LOAD_BALANCER';
  
  public const INGRESS_INGRESS_TRAFFIC_NONE = 'INGRESS_TRAFFIC_NONE';
  
  public const LAUNCH_STAGE_LAUNCH_STAGE_UNSPECIFIED = 'LAUNCH_STAGE_UNSPECIFIED';
  
  public const LAUNCH_STAGE_UNIMPLEMENTED = 'UNIMPLEMENTED';
  
  public const LAUNCH_STAGE_PRELAUNCH = 'PRELAUNCH';
  
  public const LAUNCH_STAGE_EARLY_ACCESS = 'EARLY_ACCESS';
  
  public const LAUNCH_STAGE_ALPHA = 'ALPHA';
  
  public const LAUNCH_STAGE_BETA = 'BETA';
  
  public const LAUNCH_STAGE_GA = 'GA';
  
  public const LAUNCH_STAGE_DEPRECATED = 'DEPRECATED';
  protected $collection_key = 'urls';
  
  public $annotations;
  protected $binaryAuthorizationType = GoogleCloudRunV2BinaryAuthorization::class;
  protected $binaryAuthorizationDataType = '';
  protected $buildConfigType = GoogleCloudRunV2BuildConfig::class;
  protected $buildConfigDataType = '';
  
  public $client;
  
  public $clientVersion;
  protected $conditionsType = GoogleCloudRunV2Condition::class;
  protected $conditionsDataType = 'array';
  
  public $createTime;
  
  public $creator;
  
  public $customAudiences;
  
  public $defaultUriDisabled;
  
  public $deleteTime;
  
  public $description;
  
  public $etag;
  
  public $expireTime;
  
  public $generation;
  
  public $iapEnabled;
  
  public $ingress;
  
  public $invokerIamDisabled;
  
  public $labels;
  
  public $lastModifier;
  
  public $latestCreatedRevision;
  
  public $latestReadyRevision;
  
  public $launchStage;
  protected $multiRegionSettingsType = GoogleCloudRunV2MultiRegionSettings::class;
  protected $multiRegionSettingsDataType = '';
  
  public $name;
  
  public $observedGeneration;
  
  public $reconciling;
  
  public $satisfiesPzs;
  protected $scalingType = GoogleCloudRunV2ServiceScaling::class;
  protected $scalingDataType = '';
  protected $templateType = GoogleCloudRunV2RevisionTemplate::class;
  protected $templateDataType = '';
  protected $terminalConditionType = GoogleCloudRunV2Condition::class;
  protected $terminalConditionDataType = '';
  
  public $threatDetectionEnabled;
  protected $trafficType = GoogleCloudRunV2TrafficTarget::class;
  protected $trafficDataType = 'array';
  protected $trafficStatusesType = GoogleCloudRunV2TrafficTargetStatus::class;
  protected $trafficStatusesDataType = 'array';
  
  public $uid;
  
  public $updateTime;
  
  public $uri;
  
  public $urls;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setBinaryAuthorization(GoogleCloudRunV2BinaryAuthorization $binaryAuthorization)
  {
    $this->binaryAuthorization = $binaryAuthorization;
  }
  
  public function getBinaryAuthorization()
  {
    return $this->binaryAuthorization;
  }
  
  public function setBuildConfig(GoogleCloudRunV2BuildConfig $buildConfig)
  {
    $this->buildConfig = $buildConfig;
  }
  
  public function getBuildConfig()
  {
    return $this->buildConfig;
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
  
  public function setCustomAudiences($customAudiences)
  {
    $this->customAudiences = $customAudiences;
  }
  
  public function getCustomAudiences()
  {
    return $this->customAudiences;
  }
  
  public function setDefaultUriDisabled($defaultUriDisabled)
  {
    $this->defaultUriDisabled = $defaultUriDisabled;
  }
  
  public function getDefaultUriDisabled()
  {
    return $this->defaultUriDisabled;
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
  
  public function setIapEnabled($iapEnabled)
  {
    $this->iapEnabled = $iapEnabled;
  }
  
  public function getIapEnabled()
  {
    return $this->iapEnabled;
  }
  
  public function setIngress($ingress)
  {
    $this->ingress = $ingress;
  }
  
  public function getIngress()
  {
    return $this->ingress;
  }
  
  public function setInvokerIamDisabled($invokerIamDisabled)
  {
    $this->invokerIamDisabled = $invokerIamDisabled;
  }
  
  public function getInvokerIamDisabled()
  {
    return $this->invokerIamDisabled;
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
  
  public function setMultiRegionSettings(GoogleCloudRunV2MultiRegionSettings $multiRegionSettings)
  {
    $this->multiRegionSettings = $multiRegionSettings;
  }
  
  public function getMultiRegionSettings()
  {
    return $this->multiRegionSettings;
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
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setScaling(GoogleCloudRunV2ServiceScaling $scaling)
  {
    $this->scaling = $scaling;
  }
  
  public function getScaling()
  {
    return $this->scaling;
  }
  
  public function setTemplate(GoogleCloudRunV2RevisionTemplate $template)
  {
    $this->template = $template;
  }
  
  public function getTemplate()
  {
    return $this->template;
  }
  
  public function setTerminalCondition(GoogleCloudRunV2Condition $terminalCondition)
  {
    $this->terminalCondition = $terminalCondition;
  }
  
  public function getTerminalCondition()
  {
    return $this->terminalCondition;
  }
  
  public function setThreatDetectionEnabled($threatDetectionEnabled)
  {
    $this->threatDetectionEnabled = $threatDetectionEnabled;
  }
  
  public function getThreatDetectionEnabled()
  {
    return $this->threatDetectionEnabled;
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
  
  public function setUrls($urls)
  {
    $this->urls = $urls;
  }
  
  public function getUrls()
  {
    return $this->urls;
  }
}


class_alias(GoogleCloudRunV2Service::class, 'Google_Service_CloudRun_GoogleCloudRunV2Service');
