<?php


namespace Google\Service\Config;

class TerraformError extends \Google\Model
{
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $errorDescription;
  
  public $httpResponseCode;
  
  public $resourceAddress;

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setErrorDescription($errorDescription)
  {
    $this->errorDescription = $errorDescription;
  }
  
  public function getErrorDescription()
  {
    return $this->errorDescription;
  }
  
  public function setHttpResponseCode($httpResponseCode)
  {
    $this->httpResponseCode = $httpResponseCode;
  }
  
  public function getHttpResponseCode()
  {
    return $this->httpResponseCode;
  }
  
  public function setResourceAddress($resourceAddress)
  {
    $this->resourceAddress = $resourceAddress;
  }
  
  public function getResourceAddress()
  {
    return $this->resourceAddress;
  }
}


class_alias(TerraformError::class, 'Google_Service_Config_TerraformError');
