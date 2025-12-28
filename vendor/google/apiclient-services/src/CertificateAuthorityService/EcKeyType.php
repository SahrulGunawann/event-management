<?php


namespace Google\Service\CertificateAuthorityService;

class EcKeyType extends \Google\Model
{
  
  public const SIGNATURE_ALGORITHM_EC_SIGNATURE_ALGORITHM_UNSPECIFIED = 'EC_SIGNATURE_ALGORITHM_UNSPECIFIED';
  
  public const SIGNATURE_ALGORITHM_ECDSA_P256 = 'ECDSA_P256';
  
  public const SIGNATURE_ALGORITHM_ECDSA_P384 = 'ECDSA_P384';
  
  public const SIGNATURE_ALGORITHM_EDDSA_25519 = 'EDDSA_25519';
  
  public $signatureAlgorithm;

  
  public function setSignatureAlgorithm($signatureAlgorithm)
  {
    $this->signatureAlgorithm = $signatureAlgorithm;
  }
  
  public function getSignatureAlgorithm()
  {
    return $this->signatureAlgorithm;
  }
}


class_alias(EcKeyType::class, 'Google_Service_CertificateAuthorityService_EcKeyType');
