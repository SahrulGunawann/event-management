<?php


namespace Google\Service\ServiceControl;

class OAuthInfo extends \Google\Model
{
  
  public $oauthClientId;

  
  public function setOauthClientId($oauthClientId)
  {
    $this->oauthClientId = $oauthClientId;
  }
  
  public function getOauthClientId()
  {
    return $this->oauthClientId;
  }
}


class_alias(OAuthInfo::class, 'Google_Service_ServiceControl_OAuthInfo');
