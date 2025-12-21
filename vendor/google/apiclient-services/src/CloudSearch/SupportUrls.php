<?php


namespace Google\Service\CloudSearch;

class SupportUrls extends \Google\Model
{
  
  public $adminConfigUrl;
  
  public $deletionPolicyUrl;
  
  public $gwmUrl;
  
  public $privacyPolicyUrl;
  
  public $setupUrl;
  
  public $supportUrl;
  
  public $tosUrl;

  
  public function setAdminConfigUrl($adminConfigUrl)
  {
    $this->adminConfigUrl = $adminConfigUrl;
  }
  
  public function getAdminConfigUrl()
  {
    return $this->adminConfigUrl;
  }
  
  public function setDeletionPolicyUrl($deletionPolicyUrl)
  {
    $this->deletionPolicyUrl = $deletionPolicyUrl;
  }
  
  public function getDeletionPolicyUrl()
  {
    return $this->deletionPolicyUrl;
  }
  
  public function setGwmUrl($gwmUrl)
  {
    $this->gwmUrl = $gwmUrl;
  }
  
  public function getGwmUrl()
  {
    return $this->gwmUrl;
  }
  
  public function setPrivacyPolicyUrl($privacyPolicyUrl)
  {
    $this->privacyPolicyUrl = $privacyPolicyUrl;
  }
  
  public function getPrivacyPolicyUrl()
  {
    return $this->privacyPolicyUrl;
  }
  
  public function setSetupUrl($setupUrl)
  {
    $this->setupUrl = $setupUrl;
  }
  
  public function getSetupUrl()
  {
    return $this->setupUrl;
  }
  
  public function setSupportUrl($supportUrl)
  {
    $this->supportUrl = $supportUrl;
  }
  
  public function getSupportUrl()
  {
    return $this->supportUrl;
  }
  
  public function setTosUrl($tosUrl)
  {
    $this->tosUrl = $tosUrl;
  }
  
  public function getTosUrl()
  {
    return $this->tosUrl;
  }
}


class_alias(SupportUrls::class, 'Google_Service_CloudSearch_SupportUrls');
