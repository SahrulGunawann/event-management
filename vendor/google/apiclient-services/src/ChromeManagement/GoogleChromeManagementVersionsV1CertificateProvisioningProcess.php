<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1CertificateProvisioningProcess extends \Google\Model
{
  
  public const SIGNATURE_ALGORITHM_SIGNATURE_ALGORITHM_UNSPECIFIED = 'SIGNATURE_ALGORITHM_UNSPECIFIED';
  
  public const SIGNATURE_ALGORITHM_SIGNATURE_ALGORITHM_RSA_PKCS1_V1_5_SHA256 = 'SIGNATURE_ALGORITHM_RSA_PKCS1_V1_5_SHA256';
  
  public const SIGNATURE_ALGORITHM_SIGNATURE_ALGORITHM_ECDSA_SHA256 = 'SIGNATURE_ALGORITHM_ECDSA_SHA256';
  protected $chromeOsDeviceType = GoogleChromeManagementVersionsV1ChromeOsDevice::class;
  protected $chromeOsDeviceDataType = '';
  protected $chromeOsUserSessionType = GoogleChromeManagementVersionsV1ChromeOsUserSession::class;
  protected $chromeOsUserSessionDataType = '';
  
  public $failureMessage;
  protected $genericCaConnectionType = GoogleChromeManagementVersionsV1GenericCaConnection::class;
  protected $genericCaConnectionDataType = '';
  protected $genericProfileType = GoogleChromeManagementVersionsV1GenericProfile::class;
  protected $genericProfileDataType = '';
  
  public $issuedCertificate;
  
  public $name;
  
  public $provisioningProfileId;
  protected $scepCaConnectionType = GoogleChromeManagementVersionsV1ScepCaConnection::class;
  protected $scepCaConnectionDataType = '';
  protected $scepProfileType = GoogleChromeManagementVersionsV1ScepProfile::class;
  protected $scepProfileDataType = '';
  
  public $signData;
  
  public $signature;
  
  public $signatureAlgorithm;
  
  public $startTime;
  
  public $subjectPublicKeyInfo;

  
  public function setChromeOsDevice(GoogleChromeManagementVersionsV1ChromeOsDevice $chromeOsDevice)
  {
    $this->chromeOsDevice = $chromeOsDevice;
  }
  
  public function getChromeOsDevice()
  {
    return $this->chromeOsDevice;
  }
  
  public function setChromeOsUserSession(GoogleChromeManagementVersionsV1ChromeOsUserSession $chromeOsUserSession)
  {
    $this->chromeOsUserSession = $chromeOsUserSession;
  }
  
  public function getChromeOsUserSession()
  {
    return $this->chromeOsUserSession;
  }
  
  public function setFailureMessage($failureMessage)
  {
    $this->failureMessage = $failureMessage;
  }
  
  public function getFailureMessage()
  {
    return $this->failureMessage;
  }
  
  public function setGenericCaConnection(GoogleChromeManagementVersionsV1GenericCaConnection $genericCaConnection)
  {
    $this->genericCaConnection = $genericCaConnection;
  }
  
  public function getGenericCaConnection()
  {
    return $this->genericCaConnection;
  }
  
  public function setGenericProfile(GoogleChromeManagementVersionsV1GenericProfile $genericProfile)
  {
    $this->genericProfile = $genericProfile;
  }
  
  public function getGenericProfile()
  {
    return $this->genericProfile;
  }
  
  public function setIssuedCertificate($issuedCertificate)
  {
    $this->issuedCertificate = $issuedCertificate;
  }
  
  public function getIssuedCertificate()
  {
    return $this->issuedCertificate;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProvisioningProfileId($provisioningProfileId)
  {
    $this->provisioningProfileId = $provisioningProfileId;
  }
  
  public function getProvisioningProfileId()
  {
    return $this->provisioningProfileId;
  }
  
  public function setScepCaConnection(GoogleChromeManagementVersionsV1ScepCaConnection $scepCaConnection)
  {
    $this->scepCaConnection = $scepCaConnection;
  }
  
  public function getScepCaConnection()
  {
    return $this->scepCaConnection;
  }
  
  public function setScepProfile(GoogleChromeManagementVersionsV1ScepProfile $scepProfile)
  {
    $this->scepProfile = $scepProfile;
  }
  
  public function getScepProfile()
  {
    return $this->scepProfile;
  }
  
  public function setSignData($signData)
  {
    $this->signData = $signData;
  }
  
  public function getSignData()
  {
    return $this->signData;
  }
  
  public function setSignature($signature)
  {
    $this->signature = $signature;
  }
  
  public function getSignature()
  {
    return $this->signature;
  }
  
  public function setSignatureAlgorithm($signatureAlgorithm)
  {
    $this->signatureAlgorithm = $signatureAlgorithm;
  }
  
  public function getSignatureAlgorithm()
  {
    return $this->signatureAlgorithm;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setSubjectPublicKeyInfo($subjectPublicKeyInfo)
  {
    $this->subjectPublicKeyInfo = $subjectPublicKeyInfo;
  }
  
  public function getSubjectPublicKeyInfo()
  {
    return $this->subjectPublicKeyInfo;
  }
}


class_alias(GoogleChromeManagementVersionsV1CertificateProvisioningProcess::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1CertificateProvisioningProcess');
