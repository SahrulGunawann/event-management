<?php


namespace Google\Service\Directory;

class ChangeChromeOsDeviceStatusResult extends \Google\Model
{
  
  public $deviceId;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  protected $responseType = ChangeChromeOsDeviceStatusSucceeded::class;
  protected $responseDataType = '';

  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setResponse(ChangeChromeOsDeviceStatusSucceeded $response)
  {
    $this->response = $response;
  }
  
  public function getResponse()
  {
    return $this->response;
  }
}


class_alias(ChangeChromeOsDeviceStatusResult::class, 'Google_Service_Directory_ChangeChromeOsDeviceStatusResult');
