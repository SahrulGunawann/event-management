<?php


namespace Google\Service\Kmsinventory;

class GoogleCloudKmsV1CryptoKeyVersion extends \Google\Model
{
  
  public const ALGORITHM_CRYPTO_KEY_VERSION_ALGORITHM_UNSPECIFIED = 'CRYPTO_KEY_VERSION_ALGORITHM_UNSPECIFIED';
  
  public const ALGORITHM_GOOGLE_SYMMETRIC_ENCRYPTION = 'GOOGLE_SYMMETRIC_ENCRYPTION';
  
  public const ALGORITHM_AES_128_GCM = 'AES_128_GCM';
  
  public const ALGORITHM_AES_256_GCM = 'AES_256_GCM';
  
  public const ALGORITHM_AES_128_CBC = 'AES_128_CBC';
  
  public const ALGORITHM_AES_256_CBC = 'AES_256_CBC';
  
  public const ALGORITHM_AES_128_CTR = 'AES_128_CTR';
  
  public const ALGORITHM_AES_256_CTR = 'AES_256_CTR';
  
  public const ALGORITHM_RSA_SIGN_PSS_2048_SHA256 = 'RSA_SIGN_PSS_2048_SHA256';
  
  public const ALGORITHM_RSA_SIGN_PSS_3072_SHA256 = 'RSA_SIGN_PSS_3072_SHA256';
  
  public const ALGORITHM_RSA_SIGN_PSS_4096_SHA256 = 'RSA_SIGN_PSS_4096_SHA256';
  
  public const ALGORITHM_RSA_SIGN_PSS_4096_SHA512 = 'RSA_SIGN_PSS_4096_SHA512';
  
  public const ALGORITHM_RSA_SIGN_PKCS1_2048_SHA256 = 'RSA_SIGN_PKCS1_2048_SHA256';
  
  public const ALGORITHM_RSA_SIGN_PKCS1_3072_SHA256 = 'RSA_SIGN_PKCS1_3072_SHA256';
  
  public const ALGORITHM_RSA_SIGN_PKCS1_4096_SHA256 = 'RSA_SIGN_PKCS1_4096_SHA256';
  
  public const ALGORITHM_RSA_SIGN_PKCS1_4096_SHA512 = 'RSA_SIGN_PKCS1_4096_SHA512';
  
  public const ALGORITHM_RSA_SIGN_RAW_PKCS1_2048 = 'RSA_SIGN_RAW_PKCS1_2048';
  
  public const ALGORITHM_RSA_SIGN_RAW_PKCS1_3072 = 'RSA_SIGN_RAW_PKCS1_3072';
  
  public const ALGORITHM_RSA_SIGN_RAW_PKCS1_4096 = 'RSA_SIGN_RAW_PKCS1_4096';
  
  public const ALGORITHM_RSA_DECRYPT_OAEP_2048_SHA256 = 'RSA_DECRYPT_OAEP_2048_SHA256';
  
  public const ALGORITHM_RSA_DECRYPT_OAEP_3072_SHA256 = 'RSA_DECRYPT_OAEP_3072_SHA256';
  
  public const ALGORITHM_RSA_DECRYPT_OAEP_4096_SHA256 = 'RSA_DECRYPT_OAEP_4096_SHA256';
  
  public const ALGORITHM_RSA_DECRYPT_OAEP_4096_SHA512 = 'RSA_DECRYPT_OAEP_4096_SHA512';
  
  public const ALGORITHM_RSA_DECRYPT_OAEP_2048_SHA1 = 'RSA_DECRYPT_OAEP_2048_SHA1';
  
  public const ALGORITHM_RSA_DECRYPT_OAEP_3072_SHA1 = 'RSA_DECRYPT_OAEP_3072_SHA1';
  
  public const ALGORITHM_RSA_DECRYPT_OAEP_4096_SHA1 = 'RSA_DECRYPT_OAEP_4096_SHA1';
  
  public const ALGORITHM_EC_SIGN_P256_SHA256 = 'EC_SIGN_P256_SHA256';
  
  public const ALGORITHM_EC_SIGN_P384_SHA384 = 'EC_SIGN_P384_SHA384';
  
  public const ALGORITHM_EC_SIGN_SECP256K1_SHA256 = 'EC_SIGN_SECP256K1_SHA256';
  
  public const ALGORITHM_EC_SIGN_ED25519 = 'EC_SIGN_ED25519';
  
  public const ALGORITHM_HMAC_SHA256 = 'HMAC_SHA256';
  
  public const ALGORITHM_HMAC_SHA1 = 'HMAC_SHA1';
  
  public const ALGORITHM_HMAC_SHA384 = 'HMAC_SHA384';
  
  public const ALGORITHM_HMAC_SHA512 = 'HMAC_SHA512';
  
  public const ALGORITHM_HMAC_SHA224 = 'HMAC_SHA224';
  
  public const ALGORITHM_EXTERNAL_SYMMETRIC_ENCRYPTION = 'EXTERNAL_SYMMETRIC_ENCRYPTION';
  
  public const ALGORITHM_ML_KEM_768 = 'ML_KEM_768';
  
  public const ALGORITHM_ML_KEM_1024 = 'ML_KEM_1024';
  
  public const ALGORITHM_KEM_XWING = 'KEM_XWING';
  
  public const ALGORITHM_PQ_SIGN_ML_DSA_44 = 'PQ_SIGN_ML_DSA_44';
  
  public const ALGORITHM_PQ_SIGN_ML_DSA_65 = 'PQ_SIGN_ML_DSA_65';
  
  public const ALGORITHM_PQ_SIGN_ML_DSA_87 = 'PQ_SIGN_ML_DSA_87';
  
  public const ALGORITHM_PQ_SIGN_SLH_DSA_SHA2_128S = 'PQ_SIGN_SLH_DSA_SHA2_128S';
  
  public const ALGORITHM_PQ_SIGN_HASH_SLH_DSA_SHA2_128S_SHA256 = 'PQ_SIGN_HASH_SLH_DSA_SHA2_128S_SHA256';
  
  public const ALGORITHM_PQ_SIGN_ML_DSA_44_EXTERNAL_MU = 'PQ_SIGN_ML_DSA_44_EXTERNAL_MU';
  
  public const ALGORITHM_PQ_SIGN_ML_DSA_65_EXTERNAL_MU = 'PQ_SIGN_ML_DSA_65_EXTERNAL_MU';
  
  public const ALGORITHM_PQ_SIGN_ML_DSA_87_EXTERNAL_MU = 'PQ_SIGN_ML_DSA_87_EXTERNAL_MU';
  
  public const PROTECTION_LEVEL_PROTECTION_LEVEL_UNSPECIFIED = 'PROTECTION_LEVEL_UNSPECIFIED';
  
  public const PROTECTION_LEVEL_SOFTWARE = 'SOFTWARE';
  
  public const PROTECTION_LEVEL_HSM = 'HSM';
  
  public const PROTECTION_LEVEL_EXTERNAL = 'EXTERNAL';
  
  public const PROTECTION_LEVEL_EXTERNAL_VPC = 'EXTERNAL_VPC';
  
  public const PROTECTION_LEVEL_HSM_SINGLE_TENANT = 'HSM_SINGLE_TENANT';
  
  public const STATE_CRYPTO_KEY_VERSION_STATE_UNSPECIFIED = 'CRYPTO_KEY_VERSION_STATE_UNSPECIFIED';
  
  public const STATE_PENDING_GENERATION = 'PENDING_GENERATION';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_DESTROYED = 'DESTROYED';
  
  public const STATE_DESTROY_SCHEDULED = 'DESTROY_SCHEDULED';
  
  public const STATE_PENDING_IMPORT = 'PENDING_IMPORT';
  
  public const STATE_IMPORT_FAILED = 'IMPORT_FAILED';
  
  public const STATE_GENERATION_FAILED = 'GENERATION_FAILED';
  
  public const STATE_PENDING_EXTERNAL_DESTRUCTION = 'PENDING_EXTERNAL_DESTRUCTION';
  
  public const STATE_EXTERNAL_DESTRUCTION_FAILED = 'EXTERNAL_DESTRUCTION_FAILED';
  
  public $algorithm;
  protected $attestationType = GoogleCloudKmsV1KeyOperationAttestation::class;
  protected $attestationDataType = '';
  
  public $createTime;
  
  public $destroyEventTime;
  
  public $destroyTime;
  
  public $externalDestructionFailureReason;
  protected $externalProtectionLevelOptionsType = GoogleCloudKmsV1ExternalProtectionLevelOptions::class;
  protected $externalProtectionLevelOptionsDataType = '';
  
  public $generateTime;
  
  public $generationFailureReason;
  
  public $importFailureReason;
  
  public $importJob;
  
  public $importTime;
  
  public $name;
  
  public $protectionLevel;
  
  public $reimportEligible;
  
  public $state;

  
  public function setAlgorithm($algorithm)
  {
    $this->algorithm = $algorithm;
  }
  
  public function getAlgorithm()
  {
    return $this->algorithm;
  }
  
  public function setAttestation(GoogleCloudKmsV1KeyOperationAttestation $attestation)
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
  
  public function setDestroyEventTime($destroyEventTime)
  {
    $this->destroyEventTime = $destroyEventTime;
  }
  
  public function getDestroyEventTime()
  {
    return $this->destroyEventTime;
  }
  
  public function setDestroyTime($destroyTime)
  {
    $this->destroyTime = $destroyTime;
  }
  
  public function getDestroyTime()
  {
    return $this->destroyTime;
  }
  
  public function setExternalDestructionFailureReason($externalDestructionFailureReason)
  {
    $this->externalDestructionFailureReason = $externalDestructionFailureReason;
  }
  
  public function getExternalDestructionFailureReason()
  {
    return $this->externalDestructionFailureReason;
  }
  
  public function setExternalProtectionLevelOptions(GoogleCloudKmsV1ExternalProtectionLevelOptions $externalProtectionLevelOptions)
  {
    $this->externalProtectionLevelOptions = $externalProtectionLevelOptions;
  }
  
  public function getExternalProtectionLevelOptions()
  {
    return $this->externalProtectionLevelOptions;
  }
  
  public function setGenerateTime($generateTime)
  {
    $this->generateTime = $generateTime;
  }
  
  public function getGenerateTime()
  {
    return $this->generateTime;
  }
  
  public function setGenerationFailureReason($generationFailureReason)
  {
    $this->generationFailureReason = $generationFailureReason;
  }
  
  public function getGenerationFailureReason()
  {
    return $this->generationFailureReason;
  }
  
  public function setImportFailureReason($importFailureReason)
  {
    $this->importFailureReason = $importFailureReason;
  }
  
  public function getImportFailureReason()
  {
    return $this->importFailureReason;
  }
  
  public function setImportJob($importJob)
  {
    $this->importJob = $importJob;
  }
  
  public function getImportJob()
  {
    return $this->importJob;
  }
  
  public function setImportTime($importTime)
  {
    $this->importTime = $importTime;
  }
  
  public function getImportTime()
  {
    return $this->importTime;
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
  
  public function setReimportEligible($reimportEligible)
  {
    $this->reimportEligible = $reimportEligible;
  }
  
  public function getReimportEligible()
  {
    return $this->reimportEligible;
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


class_alias(GoogleCloudKmsV1CryptoKeyVersion::class, 'Google_Service_Kmsinventory_GoogleCloudKmsV1CryptoKeyVersion');
