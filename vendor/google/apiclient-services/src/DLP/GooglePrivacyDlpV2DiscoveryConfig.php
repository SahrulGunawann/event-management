<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryConfig extends \Google\Collection
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_RUNNING = 'RUNNING';
  
  public const STATUS_PAUSED = 'PAUSED';
  protected $collection_key = 'targets';
  protected $actionsType = GooglePrivacyDlpV2DataProfileAction::class;
  protected $actionsDataType = 'array';
  
  public $createTime;
  
  public $displayName;
  protected $errorsType = GooglePrivacyDlpV2Error::class;
  protected $errorsDataType = 'array';
  
  public $inspectTemplates;
  
  public $lastRunTime;
  
  public $name;
  protected $orgConfigType = GooglePrivacyDlpV2OrgConfig::class;
  protected $orgConfigDataType = '';
  protected $otherCloudStartingLocationType = GooglePrivacyDlpV2OtherCloudDiscoveryStartingLocation::class;
  protected $otherCloudStartingLocationDataType = '';
  protected $processingLocationType = GooglePrivacyDlpV2ProcessingLocation::class;
  protected $processingLocationDataType = '';
  
  public $status;
  protected $targetsType = GooglePrivacyDlpV2DiscoveryTarget::class;
  protected $targetsDataType = 'array';
  
  public $updateTime;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setInspectTemplates($inspectTemplates)
  {
    $this->inspectTemplates = $inspectTemplates;
  }
  
  public function getInspectTemplates()
  {
    return $this->inspectTemplates;
  }
  
  public function setLastRunTime($lastRunTime)
  {
    $this->lastRunTime = $lastRunTime;
  }
  
  public function getLastRunTime()
  {
    return $this->lastRunTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrgConfig(GooglePrivacyDlpV2OrgConfig $orgConfig)
  {
    $this->orgConfig = $orgConfig;
  }
  
  public function getOrgConfig()
  {
    return $this->orgConfig;
  }
  
  public function setOtherCloudStartingLocation(GooglePrivacyDlpV2OtherCloudDiscoveryStartingLocation $otherCloudStartingLocation)
  {
    $this->otherCloudStartingLocation = $otherCloudStartingLocation;
  }
  
  public function getOtherCloudStartingLocation()
  {
    return $this->otherCloudStartingLocation;
  }
  
  public function setProcessingLocation(GooglePrivacyDlpV2ProcessingLocation $processingLocation)
  {
    $this->processingLocation = $processingLocation;
  }
  
  public function getProcessingLocation()
  {
    return $this->processingLocation;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTargets($targets)
  {
    $this->targets = $targets;
  }
  
  public function getTargets()
  {
    return $this->targets;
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


class_alias(GooglePrivacyDlpV2DiscoveryConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryConfig');
