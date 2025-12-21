<?php


namespace Google\Service\AlertCenter;

class RuleViolationInfo extends \Google\Collection
{
  
  public const DATA_SOURCE_DATA_SOURCE_UNSPECIFIED = 'DATA_SOURCE_UNSPECIFIED';
  
  public const DATA_SOURCE_DRIVE = 'DRIVE';
  
  public const DATA_SOURCE_CHROME = 'CHROME';
  
  public const DATA_SOURCE_CHAT = 'CHAT';
  
  public const EVENT_TYPE_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_ACCESS_BLOCKED = 'ACCESS_BLOCKED';
  
  public const EVENT_TYPE_SHARING_BLOCKED = 'SHARING_BLOCKED';
  
  public const TRIGGER_TRIGGER_UNSPECIFIED = 'TRIGGER_UNSPECIFIED';
  
  public const TRIGGER_DRIVE_SHARE = 'DRIVE_SHARE';
  
  public const TRIGGER_CHROME_FILE_DOWNLOAD = 'CHROME_FILE_DOWNLOAD';
  
  public const TRIGGER_CHROME_FILE_UPLOAD = 'CHROME_FILE_UPLOAD';
  
  public const TRIGGER_CHROME_WEB_CONTENT_UPLOAD = 'CHROME_WEB_CONTENT_UPLOAD';
  
  public const TRIGGER_CHAT_MESSAGE_SENT = 'CHAT_MESSAGE_SENT';
  
  public const TRIGGER_CHAT_ATTACHMENT_UPLOADED = 'CHAT_ATTACHMENT_UPLOADED';
  
  public const TRIGGER_CHROME_PAGE_PRINT = 'CHROME_PAGE_PRINT';
  
  public const TRIGGER_CHROME_URL_VISITED = 'CHROME_URL_VISITED';
  protected $collection_key = 'triggeredActionTypes';
  
  public $dataSource;
  
  public $eventType;
  protected $matchInfoType = MatchInfo::class;
  protected $matchInfoDataType = 'array';
  
  public $recipients;
  protected $resourceInfoType = ResourceInfo::class;
  protected $resourceInfoDataType = '';
  protected $ruleInfoType = RuleInfo::class;
  protected $ruleInfoDataType = '';
  
  public $suppressedActionTypes;
  
  public $trigger;
  protected $triggeredActionInfoType = ActionInfo::class;
  protected $triggeredActionInfoDataType = 'array';
  
  public $triggeredActionTypes;
  
  public $triggeringUserEmail;

  
  public function setDataSource($dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setMatchInfo($matchInfo)
  {
    $this->matchInfo = $matchInfo;
  }
  
  public function getMatchInfo()
  {
    return $this->matchInfo;
  }
  
  public function setRecipients($recipients)
  {
    $this->recipients = $recipients;
  }
  
  public function getRecipients()
  {
    return $this->recipients;
  }
  
  public function setResourceInfo(ResourceInfo $resourceInfo)
  {
    $this->resourceInfo = $resourceInfo;
  }
  
  public function getResourceInfo()
  {
    return $this->resourceInfo;
  }
  
  public function setRuleInfo(RuleInfo $ruleInfo)
  {
    $this->ruleInfo = $ruleInfo;
  }
  
  public function getRuleInfo()
  {
    return $this->ruleInfo;
  }
  
  public function setSuppressedActionTypes($suppressedActionTypes)
  {
    $this->suppressedActionTypes = $suppressedActionTypes;
  }
  
  public function getSuppressedActionTypes()
  {
    return $this->suppressedActionTypes;
  }
  
  public function setTrigger($trigger)
  {
    $this->trigger = $trigger;
  }
  
  public function getTrigger()
  {
    return $this->trigger;
  }
  
  public function setTriggeredActionInfo($triggeredActionInfo)
  {
    $this->triggeredActionInfo = $triggeredActionInfo;
  }
  
  public function getTriggeredActionInfo()
  {
    return $this->triggeredActionInfo;
  }
  
  public function setTriggeredActionTypes($triggeredActionTypes)
  {
    $this->triggeredActionTypes = $triggeredActionTypes;
  }
  
  public function getTriggeredActionTypes()
  {
    return $this->triggeredActionTypes;
  }
  
  public function setTriggeringUserEmail($triggeringUserEmail)
  {
    $this->triggeringUserEmail = $triggeringUserEmail;
  }
  
  public function getTriggeringUserEmail()
  {
    return $this->triggeringUserEmail;
  }
}


class_alias(RuleViolationInfo::class, 'Google_Service_AlertCenter_RuleViolationInfo');
