<?php


namespace Google\Service\CertificateAuthorityService;

class RevokedCertificate extends \Google\Model
{
  
  public const REVOCATION_REASON_REVOCATION_REASON_UNSPECIFIED = 'REVOCATION_REASON_UNSPECIFIED';
  
  public const REVOCATION_REASON_KEY_COMPROMISE = 'KEY_COMPROMISE';
  
  public const REVOCATION_REASON_CERTIFICATE_AUTHORITY_COMPROMISE = 'CERTIFICATE_AUTHORITY_COMPROMISE';
  
  public const REVOCATION_REASON_AFFILIATION_CHANGED = 'AFFILIATION_CHANGED';
  
  public const REVOCATION_REASON_SUPERSEDED = 'SUPERSEDED';
  
  public const REVOCATION_REASON_CESSATION_OF_OPERATION = 'CESSATION_OF_OPERATION';
  
  public const REVOCATION_REASON_CERTIFICATE_HOLD = 'CERTIFICATE_HOLD';
  
  public const REVOCATION_REASON_PRIVILEGE_WITHDRAWN = 'PRIVILEGE_WITHDRAWN';
  
  public const REVOCATION_REASON_ATTRIBUTE_AUTHORITY_COMPROMISE = 'ATTRIBUTE_AUTHORITY_COMPROMISE';
  
  public $certificate;
  
  public $hexSerialNumber;
  
  public $revocationReason;

  
  public function setCertificate($certificate)
  {
    $this->certificate = $certificate;
  }
  
  public function getCertificate()
  {
    return $this->certificate;
  }
  
  public function setHexSerialNumber($hexSerialNumber)
  {
    $this->hexSerialNumber = $hexSerialNumber;
  }
  
  public function getHexSerialNumber()
  {
    return $this->hexSerialNumber;
  }
  
  public function setRevocationReason($revocationReason)
  {
    $this->revocationReason = $revocationReason;
  }
  
  public function getRevocationReason()
  {
    return $this->revocationReason;
  }
}


class_alias(RevokedCertificate::class, 'Google_Service_CertificateAuthorityService_RevokedCertificate');
