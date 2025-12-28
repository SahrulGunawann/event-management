<?php


namespace Google\Service\Datastream;

class SalesforceProfile extends \Google\Model
{
  
  public $domain;
  protected $oauth2ClientCredentialsType = Oauth2ClientCredentials::class;
  protected $oauth2ClientCredentialsDataType = '';
  protected $userCredentialsType = UserCredentials::class;
  protected $userCredentialsDataType = '';

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setOauth2ClientCredentials(Oauth2ClientCredentials $oauth2ClientCredentials)
  {
    $this->oauth2ClientCredentials = $oauth2ClientCredentials;
  }
  
  public function getOauth2ClientCredentials()
  {
    return $this->oauth2ClientCredentials;
  }
  
  public function setUserCredentials(UserCredentials $userCredentials)
  {
    $this->userCredentials = $userCredentials;
  }
  
  public function getUserCredentials()
  {
    return $this->userCredentials;
  }
}


class_alias(SalesforceProfile::class, 'Google_Service_Datastream_SalesforceProfile');
