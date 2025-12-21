<?php


namespace Google\Service\CloudKMS;

class PublicKey extends \Google\Model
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
  
  public const PUBLIC_KEY_FORMAT_PUBLIC_KEY_FORMAT_UNSPECIFIED = 'PUBLIC_KEY_FORMAT_UNSPECIFIED';
  
  public const PUBLIC_KEY_FORMAT_PEM = 'PEM';
  
  public const PUBLIC_KEY_FORMAT_DER = 'DER';
  
  public const PUBLIC_KEY_FORMAT_NIST_PQC = 'NIST_PQC';
  
  public const PUBLIC_KEY_FORMAT_XWING_RAW_BYTES = 'XWING_RAW_BYTES';
  
  public $algorithm;
  
  public $name;
  
  public $pem;
  
  public $pemCrc32c;
  
  public $protectionLevel;
  protected $publicKeyType = ChecksummedData::class;
  protected $publicKeyDataType = '';
  
  public $publicKeyFormat;

  
  public function setAlgorithm($algorithm)
  {
    $this->algorithm = $algorithm;
  }
  
  public function getAlgorithm()
  {
    return $this->algorithm;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPem($pem)
  {
    $this->pem = $pem;
  }
  
  public function getPem()
  {
    return $this->pem;
  }
  
  public function setPemCrc32c($pemCrc32c)
  {
    $this->pemCrc32c = $pemCrc32c;
  }
  
  public function getPemCrc32c()
  {
    return $this->pemCrc32c;
  }
  
  public function setProtectionLevel($protectionLevel)
  {
    $this->protectionLevel = $protectionLevel;
  }
  
  public function getProtectionLevel()
  {
    return $this->protectionLevel;
  }
  
  public function setPublicKey(ChecksummedData $publicKey)
  {
    $this->publicKey = $publicKey;
  }
  
  public function getPublicKey()
  {
    return $this->publicKey;
  }
  
  public function setPublicKeyFormat($publicKeyFormat)
  {
    $this->publicKeyFormat = $publicKeyFormat;
  }
  
  public function getPublicKeyFormat()
  {
    return $this->publicKeyFormat;
  }
}


class_alias(PublicKey::class, 'Google_Service_CloudKMS_PublicKey');
