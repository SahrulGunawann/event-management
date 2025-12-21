<?php


namespace Google\Service\CloudControlsPartnerService;

class ConnectionError extends \Google\Model
{
  
  public $errorDomain;
  
  public $errorMessage;

  
  public function setErrorDomain($errorDomain)
  {
    $this->errorDomain = $errorDomain;
  }
  
  public function getErrorDomain()
  {
    return $this->errorDomain;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
}


class_alias(ConnectionError::class, 'Google_Service_CloudControlsPartnerService_ConnectionError');
