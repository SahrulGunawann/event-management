<?php


namespace Google\Service\Monitoring;

class CollectdValueError extends \Google\Model
{
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $index;

  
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
}


class_alias(CollectdValueError::class, 'Google_Service_Monitoring_CollectdValueError');
