<?php


namespace Google\Service\DeploymentManager;

class ResourceUpdateErrorErrors extends \Google\Collection
{
  protected $collection_key = 'errorDetails';
  
  public $arguments;
  
  public $code;
  protected $debugInfoType = DebugInfo::class;
  protected $debugInfoDataType = '';
  protected $errorDetailsType = ResourceUpdateErrorErrorsErrorDetails::class;
  protected $errorDetailsDataType = 'array';
  
  public $location;
  
  public $message;

  
  public function setArguments($arguments)
  {
    $this->arguments = $arguments;
  }
  
  public function getArguments()
  {
    return $this->arguments;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setDebugInfo(DebugInfo $debugInfo)
  {
    $this->debugInfo = $debugInfo;
  }
  
  public function getDebugInfo()
  {
    return $this->debugInfo;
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


class_alias(ResourceUpdateErrorErrors::class, 'Google_Service_DeploymentManager_ResourceUpdateErrorErrors');
