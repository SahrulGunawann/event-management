<?php


namespace Google\Service\ServiceUsage;

class GoogleApiServiceusageV1beta1GetServiceIdentityResponse extends \Google\Model
{
  
  public const STATE_IDENTITY_STATE_UNSPECIFIED = 'IDENTITY_STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  protected $identityType = GoogleApiServiceusageV1beta1ServiceIdentity::class;
  protected $identityDataType = '';
  
  public $state;

  
  public function setIdentity(GoogleApiServiceusageV1beta1ServiceIdentity $identity)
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


class_alias(GoogleApiServiceusageV1beta1GetServiceIdentityResponse::class, 'Google_Service_ServiceUsage_GoogleApiServiceusageV1beta1GetServiceIdentityResponse');
