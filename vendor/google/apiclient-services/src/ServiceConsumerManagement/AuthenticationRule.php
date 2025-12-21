<?php


namespace Google\Service\ServiceConsumerManagement;

class AuthenticationRule extends \Google\Collection
{
  protected $collection_key = 'requirements';
  
  public $allowWithoutCredential;
  protected $oauthType = OAuthRequirements::class;
  protected $oauthDataType = '';
  protected $requirementsType = AuthRequirement::class;
  protected $requirementsDataType = 'array';
  
  public $selector;

  
  public function setAllowWithoutCredential($allowWithoutCredential)
  {
    $this->allowWithoutCredential = $allowWithoutCredential;
  }
  
  public function getAllowWithoutCredential()
  {
    return $this->allowWithoutCredential;
  }
  
  public function setOauth(OAuthRequirements $oauth)
  {
    $this->oauth = $oauth;
  }
  
  public function getOauth()
  {
    return $this->oauth;
  }
  
  public function setRequirements($requirements)
  {
    $this->requirements = $requirements;
  }
  
  public function getRequirements()
  {
    return $this->requirements;
  }
  
  public function setSelector($selector)
  {
    $this->selector = $selector;
  }
  
  public function getSelector()
  {
    return $this->selector;
  }
}


class_alias(AuthenticationRule::class, 'Google_Service_ServiceConsumerManagement_AuthenticationRule');
