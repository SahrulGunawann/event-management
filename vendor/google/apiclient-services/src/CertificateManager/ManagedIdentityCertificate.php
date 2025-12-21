<?php


namespace Google\Service\CertificateManager;

class ManagedIdentityCertificate extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public $identity;
  protected $provisioningIssueType = ProvisioningIssue::class;
  protected $provisioningIssueDataType = '';
  
  public $state;

  
  public function setIdentity($identity)
  {
    $this->identity = $identity;
  }
  
  public function getIdentity()
  {
    return $this->identity;
  }
  
  public function setProvisioningIssue(ProvisioningIssue $provisioningIssue)
  {
    $this->provisioningIssue = $provisioningIssue;
  }
  
  public function getProvisioningIssue()
  {
    return $this->provisioningIssue;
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


class_alias(ManagedIdentityCertificate::class, 'Google_Service_CertificateManager_ManagedIdentityCertificate');
