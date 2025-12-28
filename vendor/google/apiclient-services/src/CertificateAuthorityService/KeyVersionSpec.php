<?php


namespace Google\Service\CertificateAuthorityService;

class KeyVersionSpec extends \Google\Model
{
  
  public const ALGORITHM_SIGN_HASH_ALGORITHM_UNSPECIFIED = 'SIGN_HASH_ALGORITHM_UNSPECIFIED';
  
  public const ALGORITHM_RSA_PSS_2048_SHA256 = 'RSA_PSS_2048_SHA256';
  
  public const ALGORITHM_RSA_PSS_3072_SHA256 = 'RSA_PSS_3072_SHA256';
  
  public const ALGORITHM_RSA_PSS_4096_SHA256 = 'RSA_PSS_4096_SHA256';
  
  public const ALGORITHM_RSA_PKCS1_2048_SHA256 = 'RSA_PKCS1_2048_SHA256';
  
  public const ALGORITHM_RSA_PKCS1_3072_SHA256 = 'RSA_PKCS1_3072_SHA256';
  
  public const ALGORITHM_RSA_PKCS1_4096_SHA256 = 'RSA_PKCS1_4096_SHA256';
  
  public const ALGORITHM_EC_P256_SHA256 = 'EC_P256_SHA256';
  
  public const ALGORITHM_EC_P384_SHA384 = 'EC_P384_SHA384';
  
  public $algorithm;
  
  public $cloudKmsKeyVersion;

  
  public function setAlgorithm($algorithm)
  {
    $this->algorithm = $algorithm;
  }
  
  public function getAlgorithm()
  {
    return $this->algorithm;
  }
  
  public function setCloudKmsKeyVersion($cloudKmsKeyVersion)
  {
    $this->cloudKmsKeyVersion = $cloudKmsKeyVersion;
  }
  
  public function getCloudKmsKeyVersion()
  {
    return $this->cloudKmsKeyVersion;
  }
}


class_alias(KeyVersionSpec::class, 'Google_Service_CertificateAuthorityService_KeyVersionSpec');
