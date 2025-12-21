<?php


namespace Google\Service\CloudKMS;

class ImportJob extends \Google\Model
{
  
  public const IMPORT_METHOD_IMPORT_METHOD_UNSPECIFIED = 'IMPORT_METHOD_UNSPECIFIED';
  
  public const IMPORT_METHOD_RSA_OAEP_3072_SHA1_AES_256 = 'RSA_OAEP_3072_SHA1_AES_256';
  
  public const IMPORT_METHOD_RSA_OAEP_4096_SHA1_AES_256 = 'RSA_OAEP_4096_SHA1_AES_256';
  
  public const IMPORT_METHOD_RSA_OAEP_3072_SHA256_AES_256 = 'RSA_OAEP_3072_SHA256_AES_256';
  
  public const IMPORT_METHOD_RSA_OAEP_4096_SHA256_AES_256 = 'RSA_OAEP_4096_SHA256_AES_256';
  
  public const IMPORT_METHOD_RSA_OAEP_3072_SHA256 = 'RSA_OAEP_3072_SHA256';
  
  public const IMPORT_METHOD_RSA_OAEP_4096_SHA256 = 'RSA_OAEP_4096_SHA256';
  
  public const PROTECTION_LEVEL_PROTECTION_LEVEL_UNSPECIFIED = 'PROTECTION_LEVEL_UNSPECIFIED';
  
  public const PROTECTION_LEVEL_SOFTWARE = 'SOFTWARE';
  
  public const PROTECTION_LEVEL_HSM = 'HSM';
  
  public const PROTECTION_LEVEL_EXTERNAL = 'EXTERNAL';
  
  public const PROTECTION_LEVEL_EXTERNAL_VPC = 'EXTERNAL_VPC';
  
  public const PROTECTION_LEVEL_HSM_SINGLE_TENANT = 'HSM_SINGLE_TENANT';
  
  public const STATE_IMPORT_JOB_STATE_UNSPECIFIED = 'IMPORT_JOB_STATE_UNSPECIFIED';
  
  public const STATE_PENDING_GENERATION = 'PENDING_GENERATION';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_EXPIRED = 'EXPIRED';
  protected $attestationType = KeyOperationAttestation::class;
  protected $attestationDataType = '';
  
  public $createTime;
  
  public $cryptoKeyBackend;
  
  public $expireEventTime;
  
  public $expireTime;
  
  public $generateTime;
  
  public $importMethod;
  
  public $name;
  
  public $protectionLevel;
  protected $publicKeyType = WrappingPublicKey::class;
  protected $publicKeyDataType = '';
  
  public $state;

  
  public function setAttestation(KeyOperationAttestation $attestation)
  {
    $this->attestation = $attestation;
  }
  
  public function getAttestation()
  {
    return $this->attestation;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCryptoKeyBackend($cryptoKeyBackend)
  {
    $this->cryptoKeyBackend = $cryptoKeyBackend;
  }
  
  public function getCryptoKeyBackend()
  {
    return $this->cryptoKeyBackend;
  }
  
  public function setExpireEventTime($expireEventTime)
  {
    $this->expireEventTime = $expireEventTime;
  }
  
  public function getExpireEventTime()
  {
    return $this->expireEventTime;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setGenerateTime($generateTime)
  {
    $this->generateTime = $generateTime;
  }
  
  public function getGenerateTime()
  {
    return $this->generateTime;
  }
  
  public function setImportMethod($importMethod)
  {
    $this->importMethod = $importMethod;
  }
  
  public function getImportMethod()
  {
    return $this->importMethod;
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
  
  public function setPublicKey(WrappingPublicKey $publicKey)
  {
    $this->publicKey = $publicKey;
  }
  
  public function getPublicKey()
  {
    return $this->publicKey;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(ImportJob::class, 'Google_Service_CloudKMS_ImportJob');
