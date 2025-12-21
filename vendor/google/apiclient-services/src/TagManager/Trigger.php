<?php


namespace Google\Service\TagManager;

class Trigger extends \Google\Collection
{
  public const TYPE_eventTypeUnspecified = 'eventTypeUnspecified';
  public const TYPE_pageview = 'pageview';
  public const TYPE_domReady = 'domReady';
  public const TYPE_windowLoaded = 'windowLoaded';
  public const TYPE_customEvent = 'customEvent';
  public const TYPE_triggerGroup = 'triggerGroup';
  public const TYPE_init = 'init';
  public const TYPE_consentInit = 'consentInit';
  public const TYPE_serverPageview = 'serverPageview';
  public const TYPE_always = 'always';
  public const TYPE_firebaseAppException = 'firebaseAppException';
  public const TYPE_firebaseAppUpdate = 'firebaseAppUpdate';
  public const TYPE_firebaseCampaign = 'firebaseCampaign';
  public const TYPE_firebaseFirstOpen = 'firebaseFirstOpen';
  public const TYPE_firebaseInAppPurchase = 'firebaseInAppPurchase';
  public const TYPE_firebaseNotificationDismiss = 'firebaseNotificationDismiss';
  public const TYPE_firebaseNotificationForeground = 'firebaseNotificationForeground';
  public const TYPE_firebaseNotificationOpen = 'firebaseNotificationOpen';
  public const TYPE_firebaseNotificationReceive = 'firebaseNotificationReceive';
  public const TYPE_firebaseOsUpdate = 'firebaseOsUpdate';
  public const TYPE_firebaseSessionStart = 'firebaseSessionStart';
  public const TYPE_firebaseUserEngagement = 'firebaseUserEngagement';
  public const TYPE_formSubmission = 'formSubmission';
  public const TYPE_click = 'click';
  public const TYPE_linkClick = 'linkClick';
  public const TYPE_jsError = 'jsError';
  public const TYPE_historyChange = 'historyChange';
  public const TYPE_timer = 'timer';
  public const TYPE_ampClick = 'ampClick';
  public const TYPE_ampTimer = 'ampTimer';
  public const TYPE_ampScroll = 'ampScroll';
  public const TYPE_ampVisibility = 'ampVisibility';
  public const TYPE_youTubeVideo = 'youTubeVideo';
  public const TYPE_scrollDepth = 'scrollDepth';
  public const TYPE_elementVisibility = 'elementVisibility';
  protected $collection_key = 'parameter';
  
  public $accountId;
  protected $autoEventFilterType = Condition::class;
  protected $autoEventFilterDataType = 'array';
  protected $checkValidationType = Parameter::class;
  protected $checkValidationDataType = '';
  
  public $containerId;
  protected $continuousTimeMinMillisecondsType = Parameter::class;
  protected $continuousTimeMinMillisecondsDataType = '';
  protected $customEventFilterType = Condition::class;
  protected $customEventFilterDataType = 'array';
  protected $eventNameType = Parameter::class;
  protected $eventNameDataType = '';
  protected $filterType = Condition::class;
  protected $filterDataType = 'array';
  
  public $fingerprint;
  protected $horizontalScrollPercentageListType = Parameter::class;
  protected $horizontalScrollPercentageListDataType = '';
  protected $intervalType = Parameter::class;
  protected $intervalDataType = '';
  protected $intervalSecondsType = Parameter::class;
  protected $intervalSecondsDataType = '';
  protected $limitType = Parameter::class;
  protected $limitDataType = '';
  protected $maxTimerLengthSecondsType = Parameter::class;
  protected $maxTimerLengthSecondsDataType = '';
  
  public $name;
  
  public $notes;
  protected $parameterType = Parameter::class;
  protected $parameterDataType = 'array';
  
  public $parentFolderId;
  
  public $path;
  protected $selectorType = Parameter::class;
  protected $selectorDataType = '';
  
  public $tagManagerUrl;
  protected $totalTimeMinMillisecondsType = Parameter::class;
  protected $totalTimeMinMillisecondsDataType = '';
  
  public $triggerId;
  
  public $type;
  protected $uniqueTriggerIdType = Parameter::class;
  protected $uniqueTriggerIdDataType = '';
  protected $verticalScrollPercentageListType = Parameter::class;
  protected $verticalScrollPercentageListDataType = '';
  protected $visibilitySelectorType = Parameter::class;
  protected $visibilitySelectorDataType = '';
  protected $visiblePercentageMaxType = Parameter::class;
  protected $visiblePercentageMaxDataType = '';
  protected $visiblePercentageMinType = Parameter::class;
  protected $visiblePercentageMinDataType = '';
  protected $waitForTagsType = Parameter::class;
  protected $waitForTagsDataType = '';
  protected $waitForTagsTimeoutType = Parameter::class;
  protected $waitForTagsTimeoutDataType = '';
  
  public $workspaceId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAutoEventFilter($autoEventFilter)
  {
    $this->autoEventFilter = $autoEventFilter;
  }
  
  public function getAutoEventFilter()
  {
    return $this->autoEventFilter;
  }
  
  public function setCheckValidation(Parameter $checkValidation)
  {
    $this->checkValidation = $checkValidation;
  }
  
  public function getCheckValidation()
  {
    return $this->checkValidation;
  }
  
  public function setContainerId($containerId)
  {
    $this->containerId = $containerId;
  }
  
  public function getContainerId()
  {
    return $this->containerId;
  }
  
  public function setContinuousTimeMinMilliseconds(Parameter $continuousTimeMinMilliseconds)
  {
    $this->continuousTimeMinMilliseconds = $continuousTimeMinMilliseconds;
  }
  
  public function getContinuousTimeMinMilliseconds()
  {
    return $this->continuousTimeMinMilliseconds;
  }
  
  public function setCustomEventFilter($customEventFilter)
  {
    $this->customEventFilter = $customEventFilter;
  }
  
  public function getCustomEventFilter()
  {
    return $this->customEventFilter;
  }
  
  public function setEventName(Parameter $eventName)
  {
    $this->eventName = $eventName;
  }
  
  public function getEventName()
  {
    return $this->eventName;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setHorizontalScrollPercentageList(Parameter $horizontalScrollPercentageList)
  {
    $this->horizontalScrollPercentageList = $horizontalScrollPercentageList;
  }
  
  public function getHorizontalScrollPercentageList()
  {
    return $this->horizontalScrollPercentageList;
  }
  
  public function setInterval(Parameter $interval)
  {
    $this->interval = $interval;
  }
  
  public function getInterval()
  {
    return $this->interval;
  }
  
  public function setIntervalSeconds(Parameter $intervalSeconds)
  {
    $this->intervalSeconds = $intervalSeconds;
  }
  
  public function getIntervalSeconds()
  {
    return $this->intervalSeconds;
  }
  
  public function setLimit(Parameter $limit)
  {
    $this->limit = $limit;
  }
  
  public function getLimit()
  {
    return $this->limit;
  }
  
  public function setMaxTimerLengthSeconds(Parameter $maxTimerLengthSeconds)
  {
    $this->maxTimerLengthSeconds = $maxTimerLengthSeconds;
  }
  
  public function getMaxTimerLengthSeconds()
  {
    return $this->maxTimerLengthSeconds;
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
  
  public function setSelector(Parameter $selector)
  {
    $this->selector = $selector;
  }
  
  public function getSelector()
  {
    return $this->selector;
  }
  
  public function setTagManagerUrl($tagManagerUrl)
  {
    $this->tagManagerUrl = $tagManagerUrl;
  }
  
  public function getTagManagerUrl()
  {
    return $this->tagManagerUrl;
  }
  
  public function setTotalTimeMinMilliseconds(Parameter $totalTimeMinMilliseconds)
  {
    $this->totalTimeMinMilliseconds = $totalTimeMinMilliseconds;
  }
  
  public function getTotalTimeMinMilliseconds()
  {
    return $this->totalTimeMinMilliseconds;
  }
  
  public function setTriggerId($triggerId)
  {
    $this->triggerId = $triggerId;
  }
  
  public function getTriggerId()
  {
    return $this->triggerId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUniqueTriggerId(Parameter $uniqueTriggerId)
  {
    $this->uniqueTriggerId = $uniqueTriggerId;
  }
  
  public function getUniqueTriggerId()
  {
    return $this->uniqueTriggerId;
  }
  
  public function setVerticalScrollPercentageList(Parameter $verticalScrollPercentageList)
  {
    $this->verticalScrollPercentageList = $verticalScrollPercentageList;
  }
  
  public function getVerticalScrollPercentageList()
  {
    return $this->verticalScrollPercentageList;
  }
  
  public function setVisibilitySelector(Parameter $visibilitySelector)
  {
    $this->visibilitySelector = $visibilitySelector;
  }
  
  public function getVisibilitySelector()
  {
    return $this->visibilitySelector;
  }
  
  public function setVisiblePercentageMax(Parameter $visiblePercentageMax)
  {
    $this->visiblePercentageMax = $visiblePercentageMax;
  }
  
  public function getVisiblePercentageMax()
  {
    return $this->visiblePercentageMax;
  }
  
  public function setVisiblePercentageMin(Parameter $visiblePercentageMin)
  {
    $this->visiblePercentageMin = $visiblePercentageMin;
  }
  
  public function getVisiblePercentageMin()
  {
    return $this->visiblePercentageMin;
  }
  
  public function setWaitForTags(Parameter $waitForTags)
  {
    $this->waitForTags = $waitForTags;
  }
  
  public function getWaitForTags()
  {
    return $this->waitForTags;
  }
  
  public function setWaitForTagsTimeout(Parameter $waitForTagsTimeout)
  {
    $this->waitForTagsTimeout = $waitForTagsTimeout;
  }
  
  public function getWaitForTagsTimeout()
  {
    return $this->waitForTagsTimeout;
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


class_alias(Trigger::class, 'Google_Service_TagManager_Trigger');
