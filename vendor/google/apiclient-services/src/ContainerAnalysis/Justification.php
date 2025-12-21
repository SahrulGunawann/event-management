<?php


namespace Google\Service\ContainerAnalysis;

class Justification extends \Google\Model
{
  
  public const JUSTIFICATION_TYPE_JUSTIFICATION_TYPE_UNSPECIFIED = 'JUSTIFICATION_TYPE_UNSPECIFIED';
  
  public const JUSTIFICATION_TYPE_COMPONENT_NOT_PRESENT = 'COMPONENT_NOT_PRESENT';
  
  public const JUSTIFICATION_TYPE_VULNERABLE_CODE_NOT_PRESENT = 'VULNERABLE_CODE_NOT_PRESENT';
  
  public const JUSTIFICATION_TYPE_VULNERABLE_CODE_NOT_IN_EXECUTE_PATH = 'VULNERABLE_CODE_NOT_IN_EXECUTE_PATH';
  
  public const JUSTIFICATION_TYPE_VULNERABLE_CODE_CANNOT_BE_CONTROLLED_BY_ADVERSARY = 'VULNERABLE_CODE_CANNOT_BE_CONTROLLED_BY_ADVERSARY';
  
  public const JUSTIFICATION_TYPE_INLINE_MITIGATIONS_ALREADY_EXIST = 'INLINE_MITIGATIONS_ALREADY_EXIST';
  
  public $details;
  
  public $justificationType;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setJustificationType($justificationType)
  {
    $this->justificationType = $justificationType;
  }
  
  public function getJustificationType()
  {
    return $this->justificationType;
  }
}


class_alias(Justification::class, 'Google_Service_ContainerAnalysis_Justification');
