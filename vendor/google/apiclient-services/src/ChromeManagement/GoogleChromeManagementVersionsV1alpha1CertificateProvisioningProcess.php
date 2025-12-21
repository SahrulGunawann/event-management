<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1alpha1CertificateProvisioningProcess extends \Google\Model
{
  
  public $caConnectionAdapterConfigReference;
  protected $chromeOsDeviceType = GoogleChromeManagementVersionsV1alpha1ChromeOsDevice::class;
  protected $chromeOsDeviceDataType = '';
  protected $chromeOsUserSessionType = GoogleChromeManagementVersionsV1alpha1ChromeOsUserSession::class;
  protected $chromeOsUserSessionDataType = '';
  
  public $failureMessage;
  protected $genericCaConnectionType = GoogleChromeManagementVersionsV1alpha1GenericCaConnection::class;
  protected $genericCaConnectionDataType = '';
  protected $genericProfileType = GoogleChromeManagementVersionsV1alpha1GenericProfile::class;
  protected $genericProfileDataType = '';
  
  public $issuedCertificate;
  
  public $name;
  
  public $profileAdapterConfigReference;
  
  public $provisioningProfileId;
  
  public $signData;
  
  public $signature;
  
  public $signatureAlgorithm;
  
  public $startTime;
  
  public $subjectPublicKeyInfo;

  
  public function setCaConnectionAdapterConfigReference($caConnectionAdapterConfigReference)
  {
    $this->caConnectionAdapterConfigReference = $caConnectionAdapterConfigReference;
  }
  
  public function getCaConnectionAdapterConfigReference()
  {
    return $this->caConnectionAdapterConfigReference;
  }
  
  public function setChromeOsDevice(GoogleChromeManagementVersionsV1alpha1ChromeOsDevice $chromeOsDevice)
  {
    $this->chromeOsDevice = $chromeOsDevice;
  }
  
  public function getChromeOsDevice()
  {
    return $this->chromeOsDevice;
  }
  
  public function setChromeOsUserSession(GoogleChromeManagementVersionsV1alpha1ChromeOsUserSession $chromeOsUserSession)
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
  
  public function setGenericCaConnection(GoogleChromeManagementVersionsV1alpha1GenericCaConnection $genericCaConnection)
  {
    $this->genericCaConnection = $genericCaConnection;
  }
  
  public function getGenericCaConnection()
  {
    return $this->genericCaConnection;
  }
  
  public function setGenericProfile(GoogleChromeManagementVersionsV1alpha1GenericProfile $genericProfile)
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
  
  public function setProfileAdapterConfigReference($profileAdapterConfigReference)
  {
    $this->profileAdapterConfigReference = $profileAdapterConfigReference;
  }
  
  public function getProfileAdapterConfigReference()
  {
    return $this->profileAdapterConfigReference;
  }
  
  public function setProvisioningProfileId($provisioningProfileId)
  {
    $this->provisioningProfileId = $provisioningProfileId;
  }
  
  public function getProvisioningProfileId()
  {
    return $this->provisioningProfileId;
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


class_alias(GoogleChromeManagementVersionsV1alpha1CertificateProvisioningProcess::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1alpha1CertificateProvisioningProcess');
