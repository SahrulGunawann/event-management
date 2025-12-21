<?php


namespace Google\Service\WorkspaceEvents;

class Subscription extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public const STATE_DELETED = 'DELETED';
  
  public const SUSPENSION_REASON_ERROR_TYPE_UNSPECIFIED = 'ERROR_TYPE_UNSPECIFIED';
  
  public const SUSPENSION_REASON_USER_SCOPE_REVOKED = 'USER_SCOPE_REVOKED';
  
  public const SUSPENSION_REASON_RESOURCE_DELETED = 'RESOURCE_DELETED';
  
  public const SUSPENSION_REASON_USER_AUTHORIZATION_FAILURE = 'USER_AUTHORIZATION_FAILURE';
  
  public const SUSPENSION_REASON_ENDPOINT_PERMISSION_DENIED = 'ENDPOINT_PERMISSION_DENIED';
  
  public const SUSPENSION_REASON_ENDPOINT_NOT_FOUND = 'ENDPOINT_NOT_FOUND';
  
  public const SUSPENSION_REASON_ENDPOINT_RESOURCE_EXHAUSTED = 'ENDPOINT_RESOURCE_EXHAUSTED';
  
  public const SUSPENSION_REASON_OTHER = 'OTHER';
  protected $collection_key = 'eventTypes';
  
  public $authority;
  
  public $createTime;
  
  public $etag;
  
  public $eventTypes;
  
  public $expireTime;
  
  public $name;
  protected $notificationEndpointType = NotificationEndpoint::class;
  protected $notificationEndpointDataType = '';
  protected $payloadOptionsType = PayloadOptions::class;
  protected $payloadOptionsDataType = '';
  
  public $reconciling;
  
  public $state;
  
  public $suspensionReason;
  
  public $targetResource;
  
  public $ttl;
  
  public $uid;
  
  public $updateTime;

  
  public function setAuthority($authority)
  {
    $this->authority = $authority;
  }
  
  public function getAuthority()
  {
    return $this->authority;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setEventTypes($eventTypes)
  {
    $this->eventTypes = $eventTypes;
  }
  
  public function getEventTypes()
  {
    return $this->eventTypes;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotificationEndpoint(NotificationEndpoint $notificationEndpoint)
  {
    $this->notificationEndpoint = $notificationEndpoint;
  }
  
  public function getNotificationEndpoint()
  {
    return $this->notificationEndpoint;
  }
  
  public function setPayloadOptions(PayloadOptions $payloadOptions)
  {
    $this->payloadOptions = $payloadOptions;
  }
  
  public function getPayloadOptions()
  {
    return $this->payloadOptions;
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
  
  public function setSuspensionReason($suspensionReason)
  {
    $this->suspensionReason = $suspensionReason;
  }
  
  public function getSuspensionReason()
  {
    return $this->suspensionReason;
  }
  
  public function setTargetResource($targetResource)
  {
    $this->targetResource = $targetResource;
  }
  
  public function getTargetResource()
  {
    return $this->targetResource;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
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
}


class_alias(Subscription::class, 'Google_Service_WorkspaceEvents_Subscription');
