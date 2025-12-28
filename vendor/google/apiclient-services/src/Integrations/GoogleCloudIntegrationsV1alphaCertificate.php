<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCertificate extends \Google\Model
{
  
  public const CERTIFICATE_STATUS_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const CERTIFICATE_STATUS_ACTIVE = 'ACTIVE';
  
  public const CERTIFICATE_STATUS_EXPIRED = 'EXPIRED';
  
  public $certificateStatus;
  
  public $credentialId;
  
  public $description;
  
  public $displayName;
  
  public $name;
  protected $rawCertificateType = GoogleCloudIntegrationsV1alphaClientCertificate::class;
  protected $rawCertificateDataType = '';
  
  public $requestorId;
  
  public $validEndTime;
  
  public $validStartTime;

  
  public function setCertificateStatus($certificateStatus)
  {
    $this->certificateStatus = $certificateStatus;
  }
  
  public function getCertificateStatus()
  {
    return $this->certificateStatus;
  }
  
  public function setCredentialId($credentialId)
  {
    $this->credentialId = $credentialId;
  }
  
  public function getCredentialId()
  {
    return $this->credentialId;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRawCertificate(GoogleCloudIntegrationsV1alphaClientCertificate $rawCertificate)
  {
    $this->rawCertificate = $rawCertificate;
  }
  
  public function getRawCertificate()
  {
    return $this->rawCertificate;
  }
  
  public function setRequestorId($requestorId)
  {
    $this->requestorId = $requestorId;
  }
  
  public function getRequestorId()
  {
    return $this->requestorId;
  }
  
  public function setValidEndTime($validEndTime)
  {
    $this->validEndTime = $validEndTime;
  }
  
  public function getValidEndTime()
  {
    return $this->validEndTime;
  }
  
  public function setValidStartTime($validStartTime)
  {
    $this->validStartTime = $validStartTime;
  }
  
  public function getValidStartTime()
  {
    return $this->validStartTime;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaCertificate::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCertificate');
