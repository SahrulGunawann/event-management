<?php


namespace Google\Service\ServiceUsage;

class EnableFailure extends \Google\Model
{
  
  public $errorMessage;
  
  public $serviceId;

  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setServiceId($serviceId)
  {
    $this->serviceId = $serviceId;
  }
  
  public function getServiceId()
  {
    return $this->serviceId;
  }
}


class_alias(EnableFailure::class, 'Google_Service_ServiceUsage_EnableFailure');
