<?php


namespace Google\Service\AndroidManagement;

class PostureDetail extends \Google\Collection
{
  
  public const SECURITY_RISK_SECURITY_RISK_UNSPECIFIED = 'SECURITY_RISK_UNSPECIFIED';
  
  public const SECURITY_RISK_UNKNOWN_OS = 'UNKNOWN_OS';
  
  public const SECURITY_RISK_COMPROMISED_OS = 'COMPROMISED_OS';
  
  public const SECURITY_RISK_HARDWARE_BACKED_EVALUATION_FAILED = 'HARDWARE_BACKED_EVALUATION_FAILED';
  protected $collection_key = 'advice';
  protected $adviceType = UserFacingMessage::class;
  protected $adviceDataType = 'array';
  
  public $securityRisk;

  
  public function setAdvice($advice)
  {
    $this->advice = $advice;
  }
  
  public function getAdvice()
  {
    return $this->advice;
  }
  
  public function setSecurityRisk($securityRisk)
  {
    $this->securityRisk = $securityRisk;
  }
  
  public function getSecurityRisk()
  {
    return $this->securityRisk;
  }
}


class_alias(PostureDetail::class, 'Google_Service_AndroidManagement_PostureDetail');
