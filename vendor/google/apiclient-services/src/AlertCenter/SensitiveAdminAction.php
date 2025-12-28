<?php


namespace Google\Service\AlertCenter;

class SensitiveAdminAction extends \Google\Model
{
  
  public $actorEmail;
  
  public $eventTime;
  protected $primaryAdminChangedEventType = PrimaryAdminChangedEvent::class;
  protected $primaryAdminChangedEventDataType = '';
  protected $ssoProfileCreatedEventType = SSOProfileCreatedEvent::class;
  protected $ssoProfileCreatedEventDataType = '';
  protected $ssoProfileDeletedEventType = SSOProfileDeletedEvent::class;
  protected $ssoProfileDeletedEventDataType = '';
  protected $ssoProfileUpdatedEventType = SSOProfileUpdatedEvent::class;
  protected $ssoProfileUpdatedEventDataType = '';
  protected $superAdminPasswordResetEventType = SuperAdminPasswordResetEvent::class;
  protected $superAdminPasswordResetEventDataType = '';

  
  public function setActorEmail($actorEmail)
  {
    $this->actorEmail = $actorEmail;
  }
  
  public function getActorEmail()
  {
    return $this->actorEmail;
  }
  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setPrimaryAdminChangedEvent(PrimaryAdminChangedEvent $primaryAdminChangedEvent)
  {
    $this->primaryAdminChangedEvent = $primaryAdminChangedEvent;
  }
  
  public function getPrimaryAdminChangedEvent()
  {
    return $this->primaryAdminChangedEvent;
  }
  
  public function setSsoProfileCreatedEvent(SSOProfileCreatedEvent $ssoProfileCreatedEvent)
  {
    $this->ssoProfileCreatedEvent = $ssoProfileCreatedEvent;
  }
  
  public function getSsoProfileCreatedEvent()
  {
    return $this->ssoProfileCreatedEvent;
  }
  
  public function setSsoProfileDeletedEvent(SSOProfileDeletedEvent $ssoProfileDeletedEvent)
  {
    $this->ssoProfileDeletedEvent = $ssoProfileDeletedEvent;
  }
  
  public function getSsoProfileDeletedEvent()
  {
    return $this->ssoProfileDeletedEvent;
  }
  
  public function setSsoProfileUpdatedEvent(SSOProfileUpdatedEvent $ssoProfileUpdatedEvent)
  {
    $this->ssoProfileUpdatedEvent = $ssoProfileUpdatedEvent;
  }
  
  public function getSsoProfileUpdatedEvent()
  {
    return $this->ssoProfileUpdatedEvent;
  }
  
  public function setSuperAdminPasswordResetEvent(SuperAdminPasswordResetEvent $superAdminPasswordResetEvent)
  {
    $this->superAdminPasswordResetEvent = $superAdminPasswordResetEvent;
  }
  
  public function getSuperAdminPasswordResetEvent()
  {
    return $this->superAdminPasswordResetEvent;
  }
}


class_alias(SensitiveAdminAction::class, 'Google_Service_AlertCenter_SensitiveAdminAction');
