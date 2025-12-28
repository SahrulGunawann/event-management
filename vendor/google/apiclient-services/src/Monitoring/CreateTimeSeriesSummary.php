<?php


namespace Google\Service\Monitoring;

class CreateTimeSeriesSummary extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = Error::class;
  protected $errorsDataType = 'array';
  
  public $successPointCount;
  
  public $totalPointCount;

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setSuccessPointCount($successPointCount)
  {
    $this->successPointCount = $successPointCount;
  }
  
  public function getSuccessPointCount()
  {
    return $this->successPointCount;
  }
  
  public function setTotalPointCount($totalPointCount)
  {
    $this->totalPointCount = $totalPointCount;
  }
  
  public function getTotalPointCount()
  {
    return $this->totalPointCount;
  }
}


class_alias(CreateTimeSeriesSummary::class, 'Google_Service_Monitoring_CreateTimeSeriesSummary');
