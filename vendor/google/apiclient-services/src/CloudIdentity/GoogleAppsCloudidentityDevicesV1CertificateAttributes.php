<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1CertificateAttributes extends \Google\Model
{
  
  public const VALIDATION_STATE_CERTIFICATE_VALIDATION_STATE_UNSPECIFIED = 'CERTIFICATE_VALIDATION_STATE_UNSPECIFIED';
  
  public const VALIDATION_STATE_VALIDATION_SUCCESSFUL = 'VALIDATION_SUCCESSFUL';
  
  public const VALIDATION_STATE_VALIDATION_FAILED = 'VALIDATION_FAILED';
  protected $certificateTemplateType = GoogleAppsCloudidentityDevicesV1CertificateTemplate::class;
  protected $certificateTemplateDataType = '';
  
  public $fingerprint;
  
  public $issuer;
  
  public $serialNumber;
  
  public $subject;
  
  public $thumbprint;
  
  public $validationState;
  
  public $validityExpirationTime;
  
  public $validityStartTime;

  
  public function setCertificateTemplate(GoogleAppsCloudidentityDevicesV1CertificateTemplate $certificateTemplate)
  {
    $this->certificateTemplate = $certificateTemplate;
  }
  
  public function getCertificateTemplate()
  {
    return $this->certificateTemplate;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setIssuer($issuer)
  {
    $this->issuer = $issuer;
  }
  
  public function getIssuer()
  {
    return $this->issuer;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
  
  public function setSubject($subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
  
  public function setThumbprint($thumbprint)
  {
    $this->thumbprint = $thumbprint;
  }
  
  public function getThumbprint()
  {
    return $this->thumbprint;
  }
  
  public function setValidationState($validationState)
  {
    $this->validationState = $validationState;
  }
  
  public function getValidationState()
  {
    return $this->validationState;
  }
  
  public function setValidityExpirationTime($validityExpirationTime)
  {
    $this->validityExpirationTime = $validityExpirationTime;
  }
  
  public function getValidityExpirationTime()
  {
    return $this->validityExpirationTime;
  }
  
  public function setValidityStartTime($validityStartTime)
  {
    $this->validityStartTime = $validityStartTime;
  }
  
  public function getValidityStartTime()
  {
    return $this->validityStartTime;
  }
}


class_alias(GoogleAppsCloudidentityDevicesV1CertificateAttributes::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1CertificateAttributes');
