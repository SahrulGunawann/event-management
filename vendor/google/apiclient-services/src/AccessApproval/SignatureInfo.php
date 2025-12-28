<?php


namespace Google\Service\AccessApproval;

class SignatureInfo extends \Google\Model
{
  
  public const GOOGLE_KEY_ALGORITHM_CRYPTO_KEY_VERSION_ALGORITHM_UNSPECIFIED = 'CRYPTO_KEY_VERSION_ALGORITHM_UNSPECIFIED';
  
  public const GOOGLE_KEY_ALGORITHM_GOOGLE_SYMMETRIC_ENCRYPTION = 'GOOGLE_SYMMETRIC_ENCRYPTION';
  
  public const GOOGLE_KEY_ALGORITHM_AES_128_GCM = 'AES_128_GCM';
  
  public const GOOGLE_KEY_ALGORITHM_AES_256_GCM = 'AES_256_GCM';
  
  public const GOOGLE_KEY_ALGORITHM_AES_128_CBC = 'AES_128_CBC';
  
  public const GOOGLE_KEY_ALGORITHM_AES_256_CBC = 'AES_256_CBC';
  
  public const GOOGLE_KEY_ALGORITHM_AES_128_CTR = 'AES_128_CTR';
  
  public const GOOGLE_KEY_ALGORITHM_AES_256_CTR = 'AES_256_CTR';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_SIGN_PSS_2048_SHA256 = 'RSA_SIGN_PSS_2048_SHA256';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_SIGN_PSS_3072_SHA256 = 'RSA_SIGN_PSS_3072_SHA256';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_SIGN_PSS_4096_SHA256 = 'RSA_SIGN_PSS_4096_SHA256';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_SIGN_PSS_4096_SHA512 = 'RSA_SIGN_PSS_4096_SHA512';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_SIGN_PKCS1_2048_SHA256 = 'RSA_SIGN_PKCS1_2048_SHA256';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_SIGN_PKCS1_3072_SHA256 = 'RSA_SIGN_PKCS1_3072_SHA256';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_SIGN_PKCS1_4096_SHA256 = 'RSA_SIGN_PKCS1_4096_SHA256';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_SIGN_PKCS1_4096_SHA512 = 'RSA_SIGN_PKCS1_4096_SHA512';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_SIGN_RAW_PKCS1_2048 = 'RSA_SIGN_RAW_PKCS1_2048';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_SIGN_RAW_PKCS1_3072 = 'RSA_SIGN_RAW_PKCS1_3072';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_SIGN_RAW_PKCS1_4096 = 'RSA_SIGN_RAW_PKCS1_4096';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_DECRYPT_OAEP_2048_SHA256 = 'RSA_DECRYPT_OAEP_2048_SHA256';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_DECRYPT_OAEP_3072_SHA256 = 'RSA_DECRYPT_OAEP_3072_SHA256';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_DECRYPT_OAEP_4096_SHA256 = 'RSA_DECRYPT_OAEP_4096_SHA256';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_DECRYPT_OAEP_4096_SHA512 = 'RSA_DECRYPT_OAEP_4096_SHA512';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_DECRYPT_OAEP_2048_SHA1 = 'RSA_DECRYPT_OAEP_2048_SHA1';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_DECRYPT_OAEP_3072_SHA1 = 'RSA_DECRYPT_OAEP_3072_SHA1';
  
  public const GOOGLE_KEY_ALGORITHM_RSA_DECRYPT_OAEP_4096_SHA1 = 'RSA_DECRYPT_OAEP_4096_SHA1';
  
  public const GOOGLE_KEY_ALGORITHM_EC_SIGN_P256_SHA256 = 'EC_SIGN_P256_SHA256';
  
  public const GOOGLE_KEY_ALGORITHM_EC_SIGN_P384_SHA384 = 'EC_SIGN_P384_SHA384';
  
  public const GOOGLE_KEY_ALGORITHM_EC_SIGN_SECP256K1_SHA256 = 'EC_SIGN_SECP256K1_SHA256';
  
  public const GOOGLE_KEY_ALGORITHM_EC_SIGN_ED25519 = 'EC_SIGN_ED25519';
  
  public const GOOGLE_KEY_ALGORITHM_HMAC_SHA256 = 'HMAC_SHA256';
  
  public const GOOGLE_KEY_ALGORITHM_HMAC_SHA1 = 'HMAC_SHA1';
  
  public const GOOGLE_KEY_ALGORITHM_HMAC_SHA384 = 'HMAC_SHA384';
  
  public const GOOGLE_KEY_ALGORITHM_HMAC_SHA512 = 'HMAC_SHA512';
  
  public const GOOGLE_KEY_ALGORITHM_HMAC_SHA224 = 'HMAC_SHA224';
  
  public const GOOGLE_KEY_ALGORITHM_EXTERNAL_SYMMETRIC_ENCRYPTION = 'EXTERNAL_SYMMETRIC_ENCRYPTION';
  
  public const GOOGLE_KEY_ALGORITHM_ML_KEM_768 = 'ML_KEM_768';
  
  public const GOOGLE_KEY_ALGORITHM_ML_KEM_1024 = 'ML_KEM_1024';
  
  public const GOOGLE_KEY_ALGORITHM_KEM_XWING = 'KEM_XWING';
  
  public const GOOGLE_KEY_ALGORITHM_PQ_SIGN_ML_DSA_44 = 'PQ_SIGN_ML_DSA_44';
  
  public const GOOGLE_KEY_ALGORITHM_PQ_SIGN_ML_DSA_65 = 'PQ_SIGN_ML_DSA_65';
  
  public const GOOGLE_KEY_ALGORITHM_PQ_SIGN_ML_DSA_87 = 'PQ_SIGN_ML_DSA_87';
  
  public const GOOGLE_KEY_ALGORITHM_PQ_SIGN_SLH_DSA_SHA2_128S = 'PQ_SIGN_SLH_DSA_SHA2_128S';
  
  public const GOOGLE_KEY_ALGORITHM_PQ_SIGN_HASH_SLH_DSA_SHA2_128S_SHA256 = 'PQ_SIGN_HASH_SLH_DSA_SHA2_128S_SHA256';
  
  public const GOOGLE_KEY_ALGORITHM_PQ_SIGN_ML_DSA_44_EXTERNAL_MU = 'PQ_SIGN_ML_DSA_44_EXTERNAL_MU';
  
  public const GOOGLE_KEY_ALGORITHM_PQ_SIGN_ML_DSA_65_EXTERNAL_MU = 'PQ_SIGN_ML_DSA_65_EXTERNAL_MU';
  
  public const GOOGLE_KEY_ALGORITHM_PQ_SIGN_ML_DSA_87_EXTERNAL_MU = 'PQ_SIGN_ML_DSA_87_EXTERNAL_MU';
  
  public $customerKmsKeyVersion;
  
  public $googleKeyAlgorithm;
  
  public $googlePublicKeyPem;
  
  public $serializedApprovalRequest;
  
  public $signature;

  
  public function setCustomerKmsKeyVersion($customerKmsKeyVersion)
  {
    $this->customerKmsKeyVersion = $customerKmsKeyVersion;
  }
  
  public function getCustomerKmsKeyVersion()
  {
    return $this->customerKmsKeyVersion;
  }
  
  public function setGoogleKeyAlgorithm($googleKeyAlgorithm)
  {
    $this->googleKeyAlgorithm = $googleKeyAlgorithm;
  }
  
  public function getGoogleKeyAlgorithm()
  {
    return $this->googleKeyAlgorithm;
  }
  
  public function setGooglePublicKeyPem($googlePublicKeyPem)
  {
    $this->googlePublicKeyPem = $googlePublicKeyPem;
  }
  
  public function getGooglePublicKeyPem()
  {
    return $this->googlePublicKeyPem;
  }
  
  public function setSerializedApprovalRequest($serializedApprovalRequest)
  {
    $this->serializedApprovalRequest = $serializedApprovalRequest;
  }
  
  public function getSerializedApprovalRequest()
  {
    return $this->serializedApprovalRequest;
  }
  
  public function setSignature($signature)
  {
    $this->signature = $signature;
  }
  
  public function getSignature()
  {
    return $this->signature;
  }
}


class_alias(SignatureInfo::class, 'Google_Service_AccessApproval_SignatureInfo');
