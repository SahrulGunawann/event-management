<?php


namespace Google\Service\TagManager;

class Tag extends \Google\Collection
{
  public const TAG_FIRING_OPTION_tagFiringOptionUnspecified = 'tagFiringOptionUnspecified';
  
  public const TAG_FIRING_OPTION_unlimited = 'unlimited';
  
  public const TAG_FIRING_OPTION_oncePerEvent = 'oncePerEvent';
  
  public const TAG_FIRING_OPTION_oncePerLoad = 'oncePerLoad';
  protected $collection_key = 'teardownTag';
  
  public $accountId;
  
  public $blockingTriggerId;
  protected $consentSettingsType = TagConsentSetting::class;
  protected $consentSettingsDataType = '';
  
  public $containerId;
  
  public $fingerprint;
  
  public $firingTriggerId;
  
  public $liveOnly;
  protected $monitoringMetadataType = Parameter::class;
  protected $monitoringMetadataDataType = '';
  
  public $monitoringMetadataTagNameKey;
  
  public $name;
  
  public $notes;
  protected $parameterType = Parameter::class;
  protected $parameterDataType = 'array';
  
  public $parentFolderId;
  
  public $path;
  
  public $paused;
  protected $priorityType = Parameter::class;
  protected $priorityDataType = '';
  
  public $scheduleEndMs;
  
  public $scheduleStartMs;
  protected $setupTagType = SetupTag::class;
  protected $setupTagDataType = 'array';
  
  public $tagFiringOption;
  
  public $tagId;
  
  public $tagManagerUrl;
  protected $teardownTagType = TeardownTag::class;
  protected $teardownTagDataType = 'array';
  
  public $type;
  
  public $workspaceId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setBlockingTriggerId($blockingTriggerId)
  {
    $this->blockingTriggerId = $blockingTriggerId;
  }
  
  public function getBlockingTriggerId()
  {
    return $this->blockingTriggerId;
  }
  
  public function setConsentSettings(TagConsentSetting $consentSettings)
  {
    $this->consentSettings = $consentSettings;
  }
  
  public function getConsentSettings()
  {
    return $this->consentSettings;
  }
  
  public function setContainerId($containerId)
  {
    $this->containerId = $containerId;
  }
  
  public function getContainerId()
  {
    return $this->containerId;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setFiringTriggerId($firingTriggerId)
  {
    $this->firingTriggerId = $firingTriggerId;
  }
  
  public function getFiringTriggerId()
  {
    return $this->firingTriggerId;
  }
  
  public function setLiveOnly($liveOnly)
  {
    $this->liveOnly = $liveOnly;
  }
  
  public function getLiveOnly()
  {
    return $this->liveOnly;
  }
  
  public function setMonitoringMetadata(Parameter $monitoringMetadata)
  {
    $this->monitoringMetadata = $monitoringMetadata;
  }
  
  public function getMonitoringMetadata()
  {
    return $this->monitoringMetadata;
  }
  
  public function setMonitoringMetadataTagNameKey($monitoringMetadataTagNameKey)
  {
    $this->monitoringMetadataTagNameKey = $monitoringMetadataTagNameKey;
  }
  
  public function getMonitoringMetadataTagNameKey()
  {
    return $this->monitoringMetadataTagNameKey;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
  
  public function setParameter($parameter)
  {
    $this->parameter = $parameter;
  }
  
  public function getParameter()
  {
    return $this->parameter;
  }
  
  public function setParentFolderId($parentFolderId)
  {
    $this->parentFolderId = $parentFolderId;
  }
  
  public function getParentFolderId()
  {
    return $this->parentFolderId;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setPaused($paused)
  {
    $this->paused = $paused;
  }
  
  public function getPaused()
  {
    return $this->paused;
  }
  
  public function setPriority(Parameter $priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setScheduleEndMs($scheduleEndMs)
  {
    $this->scheduleEndMs = $scheduleEndMs;
  }
  
  public function getScheduleEndMs()
  {
    return $this->scheduleEndMs;
  }
  
  public function setScheduleStartMs($scheduleStartMs)
  {
    $this->scheduleStartMs = $scheduleStartMs;
  }
  
  public function getScheduleStartMs()
  {
    return $this->scheduleStartMs;
  }
  
  public function setSetupTag($setupTag)
  {
    $this->setupTag = $setupTag;
  }
  
  public function getSetupTag()
  {
    return $this->setupTag;
  }
  
  public function setTagFiringOption($tagFiringOption)
  {
    $this->tagFiringOption = $tagFiringOption;
  }
  
  public function getTagFiringOption()
  {
    return $this->tagFiringOption;
  }
  
  public function setTagId($tagId)
  {
    $this->tagId = $tagId;
  }
  
  public function getTagId()
  {
    return $this->tagId;
  }
  
  public function setTagManagerUrl($tagManagerUrl)
  {
    $this->tagManagerUrl = $tagManagerUrl;
  }
  
  public function getTagManagerUrl()
  {
    return $this->tagManagerUrl;
  }
  
  public function setTeardownTag($teardownTag)
  {
    $this->teardownTag = $teardownTag;
  }
  
  public function getTeardownTag()
  {
    return $this->teardownTag;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setWorkspaceId($workspaceId)
  {
    $this->workspaceId = $workspaceId;
  }
  
  public function getWorkspaceId()
  {
    return $this->workspaceId;
  }
}


class_alias(Tag::class, 'Google_Service_TagManager_Tag');
