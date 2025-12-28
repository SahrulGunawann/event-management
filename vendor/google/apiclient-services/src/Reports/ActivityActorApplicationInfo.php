<?php


namespace Google\Service\Reports;

class ActivityActorApplicationInfo extends \Google\Model
{
  
  public $applicationName;
  
  public $impersonation;
  
  public $oauthClientId;

  
  public function setApplicationName($applicationName)
  {
    $this->applicationName = $applicationName;
  }
  
  public function getApplicationName()
  {
    return $this->applicationName;
  }
  
  public function setImpersonation($impersonation)
  {
    $this->impersonation = $impersonation;
  }
  
  public function getImpersonation()
  {
    return $this->impersonation;
  }
  
  public function setOauthClientId($oauthClientId)
  {
    $this->oauthClientId = $oauthClientId;
  }
  
  public function getOauthClientId()
  {
    return $this->oauthClientId;
  }
}


class_alias(ActivityActorApplicationInfo::class, 'Google_Service_Reports_ActivityActorApplicationInfo');
