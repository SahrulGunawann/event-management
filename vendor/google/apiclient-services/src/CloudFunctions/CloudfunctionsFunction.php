<?php


namespace Google\Service\CloudFunctions;

class CloudfunctionsFunction extends \Google\Collection
{
  
  public const ENVIRONMENT_ENVIRONMENT_UNSPECIFIED = 'ENVIRONMENT_UNSPECIFIED';
  
  public const ENVIRONMENT_GEN_1 = 'GEN_1';
  
  public const ENVIRONMENT_GEN_2 = 'GEN_2';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DEPLOYING = 'DEPLOYING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UNKNOWN = 'UNKNOWN';
  
  public const STATE_DETACHING = 'DETACHING';
  
  public const STATE_DETACH_FAILED = 'DETACH_FAILED';
  protected $collection_key = 'stateMessages';
  protected $buildConfigType = BuildConfig::class;
  protected $buildConfigDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $environment;
  protected $eventTriggerType = EventTrigger::class;
  protected $eventTriggerDataType = '';
  
  public $kmsKeyName;
  
  public $labels;
  
  public $name;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  protected $serviceConfigType = ServiceConfig::class;
  protected $serviceConfigDataType = '';
  
  public $state;
  protected $stateMessagesType = GoogleCloudFunctionsV2StateMessage::class;
  protected $stateMessagesDataType = 'array';
  
  public $updateTime;
  protected $upgradeInfoType = UpgradeInfo::class;
  protected $upgradeInfoDataType = '';
  
  public $url;

  
  public function setBuildConfig(BuildConfig $buildConfig)
  {
    $this->buildConfig = $buildConfig;
  }
  
  public function getBuildConfig()
  {
    return $this->buildConfig;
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
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setEventTrigger(EventTrigger $eventTrigger)
  {
    $this->eventTrigger = $eventTrigger;
  }
  
  public function getEventTrigger()
  {
    return $this->eventTrigger;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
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
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setServiceConfig(ServiceConfig $serviceConfig)
  {
    $this->serviceConfig = $serviceConfig;
  }
  
  public function getServiceConfig()
  {
    return $this->serviceConfig;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateMessages($stateMessages)
  {
    $this->stateMessages = $stateMessages;
  }
  
  public function getStateMessages()
  {
    return $this->stateMessages;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUpgradeInfo(UpgradeInfo $upgradeInfo)
  {
    $this->upgradeInfo = $upgradeInfo;
  }
  
  public function getUpgradeInfo()
  {
    return $this->upgradeInfo;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(CloudfunctionsFunction::class, 'Google_Service_CloudFunctions_CloudfunctionsFunction');
