<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1SignDataRequest extends \Google\Model
{
  
  public const SIGNATURE_ALGORITHM_SIGNATURE_ALGORITHM_UNSPECIFIED = 'SIGNATURE_ALGORITHM_UNSPECIFIED';
  
  public const SIGNATURE_ALGORITHM_SIGNATURE_ALGORITHM_RSA_PKCS1_V1_5_SHA256 = 'SIGNATURE_ALGORITHM_RSA_PKCS1_V1_5_SHA256';
  
  public const SIGNATURE_ALGORITHM_SIGNATURE_ALGORITHM_ECDSA_SHA256 = 'SIGNATURE_ALGORITHM_ECDSA_SHA256';
  
  public $signData;
  
  public $signatureAlgorithm;

  
  public function setSignData($signData)
  {
    $this->signData = $signData;
  }
  
  public function getSignData()
  {
    return $this->signData;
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


class_alias(GoogleChromeManagementVersionsV1SignDataRequest::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1SignDataRequest');
