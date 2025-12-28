<?php


namespace Google\Service\BinaryAuthorization;

class PkixPublicKey extends \Google\Model
{
  
  public const SIGNATURE_ALGORITHM_SIGNATURE_ALGORITHM_UNSPECIFIED = 'SIGNATURE_ALGORITHM_UNSPECIFIED';
  
  public const SIGNATURE_ALGORITHM_RSA_PSS_2048_SHA256 = 'RSA_PSS_2048_SHA256';
  
  public const SIGNATURE_ALGORITHM_RSA_SIGN_PSS_2048_SHA256 = 'RSA_SIGN_PSS_2048_SHA256';
  
  public const SIGNATURE_ALGORITHM_RSA_PSS_3072_SHA256 = 'RSA_PSS_3072_SHA256';
  
  public const SIGNATURE_ALGORITHM_RSA_SIGN_PSS_3072_SHA256 = 'RSA_SIGN_PSS_3072_SHA256';
  
  public const SIGNATURE_ALGORITHM_RSA_PSS_4096_SHA256 = 'RSA_PSS_4096_SHA256';
  
  public const SIGNATURE_ALGORITHM_RSA_SIGN_PSS_4096_SHA256 = 'RSA_SIGN_PSS_4096_SHA256';
  
  public const SIGNATURE_ALGORITHM_RSA_PSS_4096_SHA512 = 'RSA_PSS_4096_SHA512';
  
  public const SIGNATURE_ALGORITHM_RSA_SIGN_PSS_4096_SHA512 = 'RSA_SIGN_PSS_4096_SHA512';
  
  public const SIGNATURE_ALGORITHM_RSA_SIGN_PKCS1_2048_SHA256 = 'RSA_SIGN_PKCS1_2048_SHA256';
  
  public const SIGNATURE_ALGORITHM_RSA_SIGN_PKCS1_3072_SHA256 = 'RSA_SIGN_PKCS1_3072_SHA256';
  
  public const SIGNATURE_ALGORITHM_RSA_SIGN_PKCS1_4096_SHA256 = 'RSA_SIGN_PKCS1_4096_SHA256';
  
  public const SIGNATURE_ALGORITHM_RSA_SIGN_PKCS1_4096_SHA512 = 'RSA_SIGN_PKCS1_4096_SHA512';
  
  public const SIGNATURE_ALGORITHM_ECDSA_P256_SHA256 = 'ECDSA_P256_SHA256';
  
  public const SIGNATURE_ALGORITHM_EC_SIGN_P256_SHA256 = 'EC_SIGN_P256_SHA256';
  
  public const SIGNATURE_ALGORITHM_ECDSA_P384_SHA384 = 'ECDSA_P384_SHA384';
  
  public const SIGNATURE_ALGORITHM_EC_SIGN_P384_SHA384 = 'EC_SIGN_P384_SHA384';
  
  public const SIGNATURE_ALGORITHM_ECDSA_P521_SHA512 = 'ECDSA_P521_SHA512';
  
  public const SIGNATURE_ALGORITHM_EC_SIGN_P521_SHA512 = 'EC_SIGN_P521_SHA512';
  
  public $keyId;
  
  public $publicKeyPem;
  
  public $signatureAlgorithm;

  
  public function setKeyId($keyId)
  {
    $this->keyId = $keyId;
  }
  
  public function getKeyId()
  {
    return $this->keyId;
  }
  
  public function setPublicKeyPem($publicKeyPem)
  {
    $this->publicKeyPem = $publicKeyPem;
  }
  
  public function getPublicKeyPem()
  {
    return $this->publicKeyPem;
  }
  
  public function setSignatureAlgorithm($signatureAlgorithm)
  {
    $this->signatureAlgorithm = $signatureAlgorithm;
  }
  
  public function getSignatureAlgorithm()
  {
    return $this->signatureAlgorithm;
  }
}


class_alias(PkixPublicKey::class, 'Google_Service_BinaryAuthorization_PkixPublicKey');
