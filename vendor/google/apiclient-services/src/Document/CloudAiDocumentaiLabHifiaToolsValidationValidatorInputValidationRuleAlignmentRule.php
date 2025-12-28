<?php


namespace Google\Service\Document;

class CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleAlignmentRule extends \Google\Model
{
  public const ALIGNMENT_TYPE_ALIGNMENT_TYPE_UNSPECIFIED = 'ALIGNMENT_TYPE_UNSPECIFIED';
  public const ALIGNMENT_TYPE_ALIGNMENT_TYPE_HORIZONTAL = 'ALIGNMENT_TYPE_HORIZONTAL';
  public const ALIGNMENT_TYPE_ALIGNMENT_TYPE_VERTICAL = 'ALIGNMENT_TYPE_VERTICAL';
  
  public $alignmentType;
  
  public $tolerance;

  
  public function setAlignmentType($alignmentType)
  {
    $this->alignmentType = $alignmentType;
  }
  
  public function getAlignmentType()
  {
    return $this->alignmentType;
  }
  
  public function setTolerance($tolerance)
  {
    $this->tolerance = $tolerance;
  }
  
  public function getTolerance()
  {
    return $this->tolerance;
  }
}


class_alias(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleAlignmentRule::class, 'Google_Service_Document_CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleAlignmentRule');
