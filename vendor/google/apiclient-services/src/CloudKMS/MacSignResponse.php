<?php


namespace Google\Service\CloudKMS;

class MacSignResponse extends \Google\Model
{
  
  public const PROTECTION_LEVEL_PROTECTION_LEVEL_UNSPECIFIED = 'PROTECTION_LEVEL_UNSPECIFIED';
  
  public const PROTECTION_LEVEL_SOFTWARE = 'SOFTWARE';
  
  public const PROTECTION_LEVEL_HSM = 'HSM';
  
  public const PROTECTION_LEVEL_EXTERNAL = 'EXTERNAL';
  
  public const PROTECTION_LEVEL_EXTERNAL_VPC = 'EXTERNAL_VPC';
  
  public const PROTECTION_LEVEL_HSM_SINGLE_TENANT = 'HSM_SINGLE_TENANT';
  
  public $mac;
  
  public $macCrc32c;
  
  public $name;
  
  public $protectionLevel;
  
  public $verifiedDataCrc32c;

  
  public function setMac($mac)
  {
    $this->mac = $mac;
  }
  
  public function getMac()
  {
    return $this->mac;
  }
  
  public function setMacCrc32c($macCrc32c)
  {
    $this->macCrc32c = $macCrc32c;
  }
  
  public function getMacCrc32c()
  {
    return $this->macCrc32c;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProtectionLevel($protectionLevel)
  {
    $this->protectionLevel = $protectionLevel;
  }
  
  public function getProtectionLevel()
  {
    return $this->protectionLevel;
  }
  
  public function setVerifiedDataCrc32c($verifiedDataCrc32c)
  {
    $this->verifiedDataCrc32c = $verifiedDataCrc32c;
  }
  
  public function getVerifiedDataCrc32c()
  {
    return $this->verifiedDataCrc32c;
  }
}


class_alias(MacSignResponse::class, 'Google_Service_CloudKMS_MacSignResponse');
