<?php


namespace Google\Service\Compute;

class InstanceGroupManagerResizeRequestStatusLastAttemptErrorErrors extends \Google\Collection
{
  protected $collection_key = 'errorDetails';
  
  public $code;
  protected $errorDetailsType = InstanceGroupManagerResizeRequestStatusLastAttemptErrorErrorsErrorDetails::class;
  protected $errorDetailsDataType = 'array';
  
  public $location;
  
  public $message;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setErrorDetails($errorDetails)
  {
    $this->errorDetails = $errorDetails;
  }
  
  public function getErrorDetails()
  {
    return $this->errorDetails;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(InstanceGroupManagerResizeRequestStatusLastAttemptErrorErrors::class, 'Google_Service_Compute_InstanceGroupManagerResizeRequestStatusLastAttemptErrorErrors');
