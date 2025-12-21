<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1SetFailureRequest extends \Google\Model
{
  
  public $errorMessage;

  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
}


class_alias(GoogleChromeManagementVersionsV1SetFailureRequest::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1SetFailureRequest');
