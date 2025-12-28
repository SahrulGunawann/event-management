<?php


namespace Google\Service\ServiceUsage;

class GetServiceIdentityResponse extends \Google\Model
{
  
  public const STATE_IDENTITY_STATE_UNSPECIFIED = 'IDENTITY_STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  protected $identityType = ServiceIdentity::class;
  protected $identityDataType = '';
  
  public $state;

  
  public function setIdentity(ServiceIdentity $identity)
  {
    $this->identity = $identity;
  }
  
  public function getIdentity()
  {
    return $this->identity;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GetServiceIdentityResponse::class, 'Google_Service_ServiceUsage_GetServiceIdentityResponse');
