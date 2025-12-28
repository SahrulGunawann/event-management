<?php


namespace Google\Service\ServiceConsumerManagement;

class AuthRequirement extends \Google\Model
{
  
  public $audiences;
  
  public $providerId;

  
  public function setAudiences($audiences)
  {
    $this->audiences = $audiences;
  }
  
  public function getAudiences()
  {
    return $this->audiences;
  }
  
  public function setProviderId($providerId)
  {
    $this->providerId = $providerId;
  }
  
  public function getProviderId()
  {
    return $this->providerId;
  }
}


class_alias(AuthRequirement::class, 'Google_Service_ServiceConsumerManagement_AuthRequirement');
