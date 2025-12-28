<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1CheckCloudIdentityAccountsExistRequest extends \Google\Model
{
  
  public $domain;
  
  public $primaryAdminEmail;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setPrimaryAdminEmail($primaryAdminEmail)
  {
    $this->primaryAdminEmail = $primaryAdminEmail;
  }
  
  public function getPrimaryAdminEmail()
  {
    return $this->primaryAdminEmail;
  }
}


class_alias(GoogleCloudChannelV1CheckCloudIdentityAccountsExistRequest::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1CheckCloudIdentityAccountsExistRequest');
