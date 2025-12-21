<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1DocumentEntityValidationOutputValidationResult extends \Google\Model
{
  
  public const VALIDATION_RESULT_TYPE_VALIDATION_RESULT_TYPE_UNSPECIFIED = 'VALIDATION_RESULT_TYPE_UNSPECIFIED';
  
  public const VALIDATION_RESULT_TYPE_VALIDATION_RESULT_TYPE_VALID = 'VALIDATION_RESULT_TYPE_VALID';
  
  public const VALIDATION_RESULT_TYPE_VALIDATION_RESULT_TYPE_INVALID = 'VALIDATION_RESULT_TYPE_INVALID';
  
  public const VALIDATION_RESULT_TYPE_VALIDATION_RESULT_TYPE_SKIPPED = 'VALIDATION_RESULT_TYPE_SKIPPED';
  
  public const VALIDATION_RESULT_TYPE_VALIDATION_RESULT_TYPE_NOT_APPLICABLE = 'VALIDATION_RESULT_TYPE_NOT_APPLICABLE';
  
  public $rule;
  
  public $ruleDescription;
  
  public $ruleName;
  
  public $validationDetails;
  
  public $validationResultType;

  
  public function setRule($rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
  
  public function setRuleDescription($ruleDescription)
  {
    $this->ruleDescription = $ruleDescription;
  }
  
  public function getRuleDescription()
  {
    return $this->ruleDescription;
  }
  
  public function setRuleName($ruleName)
  {
    $this->ruleName = $ruleName;
  }
  
  public function getRuleName()
  {
    return $this->ruleName;
  }
  
  public function setValidationDetails($validationDetails)
  {
    $this->validationDetails = $validationDetails;
  }
  
  public function getValidationDetails()
  {
    return $this->validationDetails;
  }
  
  public function setValidationResultType($validationResultType)
  {
    $this->validationResultType = $validationResultType;
  }
  
  public function getValidationResultType()
  {
    return $this->validationResultType;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentEntityValidationOutputValidationResult::class, 'Google_Service_Document_GoogleCloudDocumentaiV1DocumentEntityValidationOutputValidationResult');
