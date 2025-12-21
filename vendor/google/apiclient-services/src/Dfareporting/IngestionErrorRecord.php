<?php


namespace Google\Service\Dfareporting;

class IngestionErrorRecord extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = FieldError::class;
  protected $errorsDataType = 'array';
  
  public $recordId;

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setRecordId($recordId)
  {
    $this->recordId = $recordId;
  }
  
  public function getRecordId()
  {
    return $this->recordId;
  }
}


class_alias(IngestionErrorRecord::class, 'Google_Service_Dfareporting_IngestionErrorRecord');
