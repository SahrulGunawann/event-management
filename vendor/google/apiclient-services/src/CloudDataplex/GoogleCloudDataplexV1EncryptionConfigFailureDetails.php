<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EncryptionConfigFailureDetails extends \Google\Model
{
  
  public const ERROR_CODE_UNKNOWN = 'UNKNOWN';
  
  public const ERROR_CODE_INTERNAL_ERROR = 'INTERNAL_ERROR';
  
  public const ERROR_CODE_REQUIRE_USER_ACTION = 'REQUIRE_USER_ACTION';
  
  public $errorCode;
  
  public $errorMessage;

  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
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


class_alias(GoogleCloudDataplexV1EncryptionConfigFailureDetails::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EncryptionConfigFailureDetails');
