<?php


namespace Google\Service\CertificateAuthorityService;

class RevokeCertificateRequest extends \Google\Model
{
  
  public const REASON_REVOCATION_REASON_UNSPECIFIED = 'REVOCATION_REASON_UNSPECIFIED';
  
  public const REASON_KEY_COMPROMISE = 'KEY_COMPROMISE';
  
  public const REASON_CERTIFICATE_AUTHORITY_COMPROMISE = 'CERTIFICATE_AUTHORITY_COMPROMISE';
  
  public const REASON_AFFILIATION_CHANGED = 'AFFILIATION_CHANGED';
  
  public const REASON_SUPERSEDED = 'SUPERSEDED';
  
  public const REASON_CESSATION_OF_OPERATION = 'CESSATION_OF_OPERATION';
  
  public const REASON_CERTIFICATE_HOLD = 'CERTIFICATE_HOLD';
  
  public const REASON_PRIVILEGE_WITHDRAWN = 'PRIVILEGE_WITHDRAWN';
  
  public const REASON_ATTRIBUTE_AUTHORITY_COMPROMISE = 'ATTRIBUTE_AUTHORITY_COMPROMISE';
  
  public $reason;
  
  public $requestId;

  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(RevokeCertificateRequest::class, 'Google_Service_CertificateAuthorityService_RevokeCertificateRequest');
