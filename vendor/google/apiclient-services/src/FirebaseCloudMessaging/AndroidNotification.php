<?php


namespace Google\Service\FirebaseCloudMessaging;

class AndroidNotification extends \Google\Collection
{
  
  public const NOTIFICATION_PRIORITY_PRIORITY_UNSPECIFIED = 'PRIORITY_UNSPECIFIED';
  
  public const NOTIFICATION_PRIORITY_PRIORITY_MIN = 'PRIORITY_MIN';
  
  public const NOTIFICATION_PRIORITY_PRIORITY_LOW = 'PRIORITY_LOW';
  
  public const NOTIFICATION_PRIORITY_PRIORITY_DEFAULT = 'PRIORITY_DEFAULT';
  
  public const NOTIFICATION_PRIORITY_PRIORITY_HIGH = 'PRIORITY_HIGH';
  
  public const NOTIFICATION_PRIORITY_PRIORITY_MAX = 'PRIORITY_MAX';
  
  public const PROXY_PROXY_UNSPECIFIED = 'PROXY_UNSPECIFIED';
  
  public const PROXY_ALLOW = 'ALLOW';
  
  public const PROXY_DENY = 'DENY';
  
  public const PROXY_IF_PRIORITY_LOWERED = 'IF_PRIORITY_LOWERED';
  
  public const VISIBILITY_VISIBILITY_UNSPECIFIED = 'VISIBILITY_UNSPECIFIED';
  
  public const VISIBILITY_PRIVATE = 'PRIVATE';
  
  public const VISIBILITY_PUBLIC = 'PUBLIC';
  
  public const VISIBILITY_SECRET = 'SECRET';
  protected $collection_key = 'vibrateTimings';
  
  public $body;
  
  public $bodyLocArgs;
  
  public $bodyLocKey;
  
  public $bypassProxyNotification;
  
  public $channelId;
  
  public $clickAction;
  
  public $color;
  
  public $defaultLightSettings;
  
  public $defaultSound;
  
  public $defaultVibrateTimings;
  
  public $eventTime;
  
  public $icon;
  
  public $image;
  protected $lightSettingsType = LightSettings::class;
  protected $lightSettingsDataType = '';
  
  public $localOnly;
  
  public $notificationCount;
  
  public $notificationPriority;
  
  public $proxy;
  
  public $sound;
  
  public $sticky;
  
  public $tag;
  
  public $ticker;
  
  public $title;
  
  public $titleLocArgs;
  
  public $titleLocKey;
  
  public $vibrateTimings;
  
  public $visibility;

  
  public function setBody($body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setBodyLocArgs($bodyLocArgs)
  {
    $this->bodyLocArgs = $bodyLocArgs;
  }
  
  public function getBodyLocArgs()
  {
    return $this->bodyLocArgs;
  }
  
  public function setBodyLocKey($bodyLocKey)
  {
    $this->bodyLocKey = $bodyLocKey;
  }
  
  public function getBodyLocKey()
  {
    return $this->bodyLocKey;
  }
  
  public function setBypassProxyNotification($bypassProxyNotification)
  {
    $this->bypassProxyNotification = $bypassProxyNotification;
  }
  
  public function getBypassProxyNotification()
  {
    return $this->bypassProxyNotification;
  }
  
  public function setChannelId($channelId)
  {
    $this->channelId = $channelId;
  }
  
  public function getChannelId()
  {
    return $this->channelId;
  }
  
  public function setClickAction($clickAction)
  {
    $this->clickAction = $clickAction;
  }
  
  public function getClickAction()
  {
    return $this->clickAction;
  }
  
  public function setColor($color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setDefaultLightSettings($defaultLightSettings)
  {
    $this->defaultLightSettings = $defaultLightSettings;
  }
  
  public function getDefaultLightSettings()
  {
    return $this->defaultLightSettings;
  }
  
  public function setDefaultSound($defaultSound)
  {
    $this->defaultSound = $defaultSound;
  }
  
  public function getDefaultSound()
  {
    return $this->defaultSound;
  }
  
  public function setDefaultVibrateTimings($defaultVibrateTimings)
  {
    $this->defaultVibrateTimings = $defaultVibrateTimings;
  }
  
  public function getDefaultVibrateTimings()
  {
    return $this->defaultVibrateTimings;
  }
  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setIcon($icon)
  {
    $this->icon = $icon;
  }
  
  public function getIcon()
  {
    return $this->icon;
  }
  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setLightSettings(LightSettings $lightSettings)
  {
    $this->lightSettings = $lightSettings;
  }
  
  public function getLightSettings()
  {
    return $this->lightSettings;
  }
  
  public function setLocalOnly($localOnly)
  {
    $this->localOnly = $localOnly;
  }
  
  public function getLocalOnly()
  {
    return $this->localOnly;
  }
  
  public function setNotificationCount($notificationCount)
  {
    $this->notificationCount = $notificationCount;
  }
  
  public function getNotificationCount()
  {
    return $this->notificationCount;
  }
  
  public function setNotificationPriority($notificationPriority)
  {
    $this->notificationPriority = $notificationPriority;
  }
  
  public function getNotificationPriority()
  {
    return $this->notificationPriority;
  }
  
  public function setProxy($proxy)
  {
    $this->proxy = $proxy;
  }
  
  public function getProxy()
  {
    return $this->proxy;
  }
  
  public function setSound($sound)
  {
    $this->sound = $sound;
  }
  
  public function getSound()
  {
    return $this->sound;
  }
  
  public function setSticky($sticky)
  {
    $this->sticky = $sticky;
  }
  
  public function getSticky()
  {
    return $this->sticky;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
  
  public function setTicker($ticker)
  {
    $this->ticker = $ticker;
  }
  
  public function getTicker()
  {
    return $this->ticker;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setTitleLocArgs($titleLocArgs)
  {
    $this->titleLocArgs = $titleLocArgs;
  }
  
  public function getTitleLocArgs()
  {
    return $this->titleLocArgs;
  }
  
  public function setTitleLocKey($titleLocKey)
  {
    $this->titleLocKey = $titleLocKey;
  }
  
  public function getTitleLocKey()
  {
    return $this->titleLocKey;
  }
  
  public function setVibrateTimings($vibrateTimings)
  {
    $this->vibrateTimings = $vibrateTimings;
  }
  
  public function getVibrateTimings()
  {
    return $this->vibrateTimings;
  }
  
  public function setVisibility($visibility)
  {
    $this->visibility = $visibility;
  }
  
  public function getVisibility()
  {
    return $this->visibility;
  }
}


class_alias(AndroidNotification::class, 'Google_Service_FirebaseCloudMessaging_AndroidNotification');
