<?php


namespace Google\Service\Document;

class CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFormValidation extends \Google\Model
{
  public const VALIDATION_OPERATOR_OPERATION_TYPE_UNSPECIFIED = 'OPERATION_TYPE_UNSPECIFIED';
  public const VALIDATION_OPERATOR_OPERATION_TYPE_EQ = 'OPERATION_TYPE_EQ';
  public const VALIDATION_OPERATOR_OPERATION_TYPE_NE = 'OPERATION_TYPE_NE';
  public const VALIDATION_OPERATOR_OPERATION_TYPE_LT = 'OPERATION_TYPE_LT';
  public const VALIDATION_OPERATOR_OPERATION_TYPE_LE = 'OPERATION_TYPE_LE';
  public const VALIDATION_OPERATOR_OPERATION_TYPE_GT = 'OPERATION_TYPE_GT';
  public const VALIDATION_OPERATOR_OPERATION_TYPE_GE = 'OPERATION_TYPE_GE';
  protected $leftOperandType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFormValidationOperation::class;
  protected $leftOperandDataType = '';
  protected $rightOperandType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFormValidationOperation::class;
  protected $rightOperandDataType = '';
  
  public $validationOperator;

  
  public function setLeftOperand(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFormValidationOperation $leftOperand)
  {
    $this->leftOperand = $leftOperand;
  }
  
  public function getLeftOperand()
  {
    return $this->leftOperand;
  }
  
  public function setRightOperand(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFormValidationOperation $rightOperand)
  {
    $this->rightOperand = $rightOperand;
  }
  
  public function getRightOperand()
  {
    return $this->rightOperand;
  }
  
  public function setValidationOperator($validationOperator)
  {
    $this->validationOperator = $validationOperator;
  }
  
  public function getValidationOperator()
  {
    return $this->validationOperator;
  }
}


class_alias(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFormValidation::class, 'Google_Service_Document_CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFormValidation');
