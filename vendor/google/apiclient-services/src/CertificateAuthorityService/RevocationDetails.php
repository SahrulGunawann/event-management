<?php


namespace Google\Service\CertificateAuthorityService;

class RevocationDetails extends \Google\Model
{
  
  public const REVOCATION_STATE_REVOCATION_REASON_UNSPECIFIED = 'REVOCATION_REASON_UNSPECIFIED';
  
  public const REVOCATION_STATE_KEY_COMPROMISE = 'KEY_COMPROMISE';
  
  public const REVOCATION_STATE_CERTIFICATE_AUTHORITY_COMPROMISE = 'CERTIFICATE_AUTHORITY_COMPROMISE';
  
  public const REVOCATION_STATE_AFFILIATION_CHANGED = 'AFFILIATION_CHANGED';
  
  public const REVOCATION_STATE_SUPERSEDED = 'SUPERSEDED';
  
  public const REVOCATION_STATE_CESSATION_OF_OPERATION = 'CESSATION_OF_OPERATION';
  
  public const REVOCATION_STATE_CERTIFICATE_HOLD = 'CERTIFICATE_HOLD';
  
  public const REVOCATION_STATE_PRIVILEGE_WITHDRAWN = 'PRIVILEGE_WITHDRAWN';
  
  public const REVOCATION_STATE_ATTRIBUTE_AUTHORITY_COMPROMISE = 'ATTRIBUTE_AUTHORITY_COMPROMISE';
  
  public $revocationState;
  
  public $revocationTime;

  
  public function setRevocationState($revocationState)
  {
    $this->revocationState = $revocationState;
  }
  
  public function getRevocationState()
  {
    return $this->revocationState;
  }
  
  public function setRevocationTime($revocationTime)
  {
    $this->revocationTime = $revocationTime;
  }
  
  public function getRevocationTime()
  {
    return $this->revocationTime;
  }
}


class_alias(RevocationDetails::class, 'Google_Service_CertificateAuthorityService_RevocationDetails');
