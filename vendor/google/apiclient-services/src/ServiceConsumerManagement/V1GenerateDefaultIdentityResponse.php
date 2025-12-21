<?php


namespace Google\Service\ServiceConsumerManagement;

class V1GenerateDefaultIdentityResponse extends \Google\Model
{
  
  public const ATTACH_STATUS_ATTACH_STATUS_UNSPECIFIED = 'ATTACH_STATUS_UNSPECIFIED';
  
  public const ATTACH_STATUS_ATTACHED = 'ATTACHED';
  
  public const ATTACH_STATUS_ATTACH_SKIPPED = 'ATTACH_SKIPPED';
  
  public const ATTACH_STATUS_PREVIOUSLY_ATTACHED = 'PREVIOUSLY_ATTACHED';
  
  public const ATTACH_STATUS_ATTACH_DENIED_BY_ORG_POLICY = 'ATTACH_DENIED_BY_ORG_POLICY';
  
  public $attachStatus;
  protected $identityType = V1DefaultIdentity::class;
  protected $identityDataType = '';
  
  public $role;

  
  public function setAttachStatus($attachStatus)
  {
    $this->attachStatus = $attachStatus;
  }
  
  public function getAttachStatus()
  {
    return $this->attachStatus;
  }
  
  public function setIdentity(V1DefaultIdentity $identity)
  {
    $this->identity = $identity;
  }
  
  public function getIdentity()
  {
    return $this->identity;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
}


class_alias(V1GenerateDefaultIdentityResponse::class, 'Google_Service_ServiceConsumerManagement_V1GenerateDefaultIdentityResponse');
