<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2ProcessSignature extends \Google\Model
{
  
  public const SIGNATURE_TYPE_SIGNATURE_TYPE_UNSPECIFIED = 'SIGNATURE_TYPE_UNSPECIFIED';
  
  public const SIGNATURE_TYPE_SIGNATURE_TYPE_PROCESS = 'SIGNATURE_TYPE_PROCESS';
  
  public const SIGNATURE_TYPE_SIGNATURE_TYPE_FILE = 'SIGNATURE_TYPE_FILE';
  protected $memoryHashSignatureType = GoogleCloudSecuritycenterV2MemoryHashSignature::class;
  protected $memoryHashSignatureDataType = '';
  
  public $signatureType;
  protected $yaraRuleSignatureType = GoogleCloudSecuritycenterV2YaraRuleSignature::class;
  protected $yaraRuleSignatureDataType = '';

  
  public function setMemoryHashSignature(GoogleCloudSecuritycenterV2MemoryHashSignature $memoryHashSignature)
  {
    $this->memoryHashSignature = $memoryHashSignature;
  }
  
  public function getMemoryHashSignature()
  {
    return $this->memoryHashSignature;
  }
  
  public function setSignatureType($signatureType)
  {
    $this->signatureType = $signatureType;
  }
  
  public function getSignatureType()
  {
    return $this->signatureType;
  }
  
  public function setYaraRuleSignature(GoogleCloudSecuritycenterV2YaraRuleSignature $yaraRuleSignature)
  {
    $this->yaraRuleSignature = $yaraRuleSignature;
  }
  
  public function getYaraRuleSignature()
  {
    return $this->yaraRuleSignature;
  }
}


class_alias(GoogleCloudSecuritycenterV2ProcessSignature::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2ProcessSignature');
