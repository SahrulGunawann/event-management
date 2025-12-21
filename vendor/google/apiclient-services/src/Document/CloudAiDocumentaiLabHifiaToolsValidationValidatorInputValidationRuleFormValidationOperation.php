<?php


namespace Google\Service\Document;

class CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFormValidationOperation extends \Google\Collection
{
  public const OPERATION_TYPE_OPERATION_TYPE_UNSPECIFIED = 'OPERATION_TYPE_UNSPECIFIED';
  public const OPERATION_TYPE_OPERATION_TYPE_SUM = 'OPERATION_TYPE_SUM';
  public const OPERATION_TYPE_OPERATION_TYPE_SUB = 'OPERATION_TYPE_SUB';
  public const OPERATION_TYPE_OPERATION_TYPE_MUL = 'OPERATION_TYPE_MUL';
  public const OPERATION_TYPE_OPERATION_TYPE_DIV = 'OPERATION_TYPE_DIV';
  public const OPERATION_TYPE_OPERATION_TYPE_MAX = 'OPERATION_TYPE_MAX';
  public const OPERATION_TYPE_OPERATION_TYPE_MIN = 'OPERATION_TYPE_MIN';
  public const OPERATION_TYPE_OPERATION_TYPE_ABS = 'OPERATION_TYPE_ABS';
  public const OPERATION_TYPE_OPERATION_TYPE_UNIQUE = 'OPERATION_TYPE_UNIQUE';
  public const OPERATION_TYPE_OPERATION_TYPE_COUNT = 'OPERATION_TYPE_COUNT';
  protected $collection_key = 'operations';
  protected $constantsType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleConstant::class;
  protected $constantsDataType = 'array';
  protected $fieldsType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleField::class;
  protected $fieldsDataType = 'array';
  
  public $operationType;
  protected $operationsType = CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFormValidationOperation::class;
  protected $operationsDataType = 'array';

  
  public function setConstants($constants)
  {
    $this->constants = $constants;
  }
  
  public function getConstants()
  {
    return $this->constants;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setOperations($operations)
  {
    $this->operations = $operations;
  }
  
  public function getOperations()
  {
    return $this->operations;
  }
}


class_alias(CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFormValidationOperation::class, 'Google_Service_Document_CloudAiDocumentaiLabHifiaToolsValidationValidatorInputValidationRuleFormValidationOperation');
