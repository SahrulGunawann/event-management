<?php


namespace Google\Service\Monitoring;

class CollectdPayloadError extends \Google\Collection
{
  protected $collection_key = 'valueErrors';
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $index;
  protected $valueErrorsType = CollectdValueError::class;
  protected $valueErrorsDataType = 'array';

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setValueErrors($valueErrors)
  {
    $this->valueErrors = $valueErrors;
  }
  
  public function getValueErrors()
  {
    return $this->valueErrors;
  }
}


class_alias(CollectdPayloadError::class, 'Google_Service_Monitoring_CollectdPayloadError');
