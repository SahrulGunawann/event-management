<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1AttestationCredential extends \Google\Model
{
  
  public const KEY_TRUST_LEVEL_KEY_TRUST_LEVEL_UNSPECIFIED = 'KEY_TRUST_LEVEL_UNSPECIFIED';
  
  public const KEY_TRUST_LEVEL_CHROME_BROWSER_HW_KEY = 'CHROME_BROWSER_HW_KEY';
  
  public const KEY_TRUST_LEVEL_CHROME_BROWSER_OS_KEY = 'CHROME_BROWSER_OS_KEY';
  
  public const KEY_TYPE_KEY_TYPE_UNSPECIFIED = 'KEY_TYPE_UNSPECIFIED';
  
  public const KEY_TYPE_RSA_KEY = 'RSA_KEY';
  
  public const KEY_TYPE_EC_KEY = 'EC_KEY';
  
  public $keyRotationTime;
  
  public $keyTrustLevel;
  
  public $keyType;
  
  public $publicKey;

  
  public function setKeyRotationTime($keyRotationTime)
  {
    $this->keyRotationTime = $keyRotationTime;
  }
  
  public function getKeyRotationTime()
  {
    return $this->keyRotationTime;
  }
  
  public function setKeyTrustLevel($keyTrustLevel)
  {
    $this->keyTrustLevel = $keyTrustLevel;
  }
  
  public function getKeyTrustLevel()
  {
    return $this->keyTrustLevel;
  }
  
  public function setKeyType($keyType)
  {
    $this->keyType = $keyType;
  }
  
  public function getKeyType()
  {
    return $this->keyType;
  }
  
  public function setPublicKey($publicKey)
  {
    $this->publicKey = $publicKey;
  }
  
  public function getPublicKey()
  {
    return $this->publicKey;
  }
}


class_alias(GoogleChromeManagementVersionsV1AttestationCredential::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1AttestationCredential');
