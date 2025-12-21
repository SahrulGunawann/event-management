<?php


namespace Google\Service\CertificateAuthorityService;

class ExtendedKeyUsageOptions extends \Google\Model
{
  
  public $clientAuth;
  
  public $codeSigning;
  
  public $emailProtection;
  
  public $ocspSigning;
  
  public $serverAuth;
  
  public $timeStamping;

  
  public function setClientAuth($clientAuth)
  {
    $this->clientAuth = $clientAuth;
  }
  
  public function getClientAuth()
  {
    return $this->clientAuth;
  }
  
  public function setCodeSigning($codeSigning)
  {
    $this->codeSigning = $codeSigning;
  }
  
  public function getCodeSigning()
  {
    return $this->codeSigning;
  }
  
  public function setEmailProtection($emailProtection)
  {
    $this->emailProtection = $emailProtection;
  }
  
  public function getEmailProtection()
  {
    return $this->emailProtection;
  }
  
  public function setOcspSigning($ocspSigning)
  {
    $this->ocspSigning = $ocspSigning;
  }
  
  public function getOcspSigning()
  {
    return $this->ocspSigning;
  }
  
  public function setServerAuth($serverAuth)
  {
    $this->serverAuth = $serverAuth;
  }
  
  public function getServerAuth()
  {
    return $this->serverAuth;
  }
  
  public function setTimeStamping($timeStamping)
  {
    $this->timeStamping = $timeStamping;
  }
  
  public function getTimeStamping()
  {
    return $this->timeStamping;
  }
}


class_alias(ExtendedKeyUsageOptions::class, 'Google_Service_CertificateAuthorityService_ExtendedKeyUsageOptions');
