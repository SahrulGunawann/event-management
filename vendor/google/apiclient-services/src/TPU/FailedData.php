<?php


namespace Google\Service\TPU;

class FailedData extends \Google\Model
{
  protected $errorType = Status::class;
  protected $errorDataType = '';

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
}


class_alias(FailedData::class, 'Google_Service_TPU_FailedData');
