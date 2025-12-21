<?php


namespace Google\Service\Backupdr;

class WorkforceIdentityBasedOAuth2ClientID extends \Google\Model
{
  
  public $firstPartyOauth2ClientId;
  
  public $thirdPartyOauth2ClientId;

  
  public function setFirstPartyOauth2ClientId($firstPartyOauth2ClientId)
  {
    $this->firstPartyOauth2ClientId = $firstPartyOauth2ClientId;
  }
  
  public function getFirstPartyOauth2ClientId()
  {
    return $this->firstPartyOauth2ClientId;
  }
  
  public function setThirdPartyOauth2ClientId($thirdPartyOauth2ClientId)
  {
    $this->thirdPartyOauth2ClientId = $thirdPartyOauth2ClientId;
  }
  
  public function getThirdPartyOauth2ClientId()
  {
    return $this->thirdPartyOauth2ClientId;
  }
}


class_alias(WorkforceIdentityBasedOAuth2ClientID::class, 'Google_Service_Backupdr_WorkforceIdentityBasedOAuth2ClientID');
