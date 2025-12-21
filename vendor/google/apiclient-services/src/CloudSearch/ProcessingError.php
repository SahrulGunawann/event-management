<?php


namespace Google\Service\CloudSearch;

class ProcessingError extends \Google\Collection
{
  
  public const CODE_PROCESSING_ERROR_CODE_UNSPECIFIED = 'PROCESSING_ERROR_CODE_UNSPECIFIED';
  
  public const CODE_MALFORMED_REQUEST = 'MALFORMED_REQUEST';
  
  public const CODE_UNSUPPORTED_CONTENT_FORMAT = 'UNSUPPORTED_CONTENT_FORMAT';
  
  public const CODE_INDIRECT_BROKEN_ACL = 'INDIRECT_BROKEN_ACL';
  
  public const CODE_ACL_CYCLE = 'ACL_CYCLE';
  protected $collection_key = 'fieldViolations';
  
  public $code;
  
  public $errorMessage;
  protected $fieldViolationsType = FieldViolation::class;
  protected $fieldViolationsDataType = 'array';

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setFieldViolations($fieldViolations)
  {
    $this->fieldViolations = $fieldViolations;
  }
  
  public function getFieldViolations()
  {
    return $this->fieldViolations;
  }
}


class_alias(ProcessingError::class, 'Google_Service_CloudSearch_ProcessingError');
