<?php


namespace Google\Service\Bigquery;

class JobStatus extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorResultType = ErrorProto::class;
  protected $errorResultDataType = '';
  protected $errorsType = ErrorProto::class;
  protected $errorsDataType = 'array';
  
  public $state;

  
  public function setErrorResult(ErrorProto $errorResult)
  {
    $this->errorResult = $errorResult;
  }
  
  public function getErrorResult()
  {
    return $this->errorResult;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(JobStatus::class, 'Google_Service_Bigquery_JobStatus');
