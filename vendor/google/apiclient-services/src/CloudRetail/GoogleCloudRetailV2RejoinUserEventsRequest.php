<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RejoinUserEventsRequest extends \Google\Model
{
  
  public const USER_EVENT_REJOIN_SCOPE_USER_EVENT_REJOIN_SCOPE_UNSPECIFIED = 'USER_EVENT_REJOIN_SCOPE_UNSPECIFIED';
  
  public const USER_EVENT_REJOIN_SCOPE_JOINED_EVENTS = 'JOINED_EVENTS';
  
  public const USER_EVENT_REJOIN_SCOPE_UNJOINED_EVENTS = 'UNJOINED_EVENTS';
  
  public $userEventRejoinScope;

  
  public function setUserEventRejoinScope($userEventRejoinScope)
  {
    $this->userEventRejoinScope = $userEventRejoinScope;
  }
  
  public function getUserEventRejoinScope()
  {
    return $this->userEventRejoinScope;
  }
}


class_alias(GoogleCloudRetailV2RejoinUserEventsRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RejoinUserEventsRequest');
