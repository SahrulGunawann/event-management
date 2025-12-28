<?php


namespace Google\Service\Acceleratedmobilepageurl;

class AmpUrlError extends \Google\Model
{
  
  public const ERROR_CODE_ERROR_CODE_UNSPECIFIED = 'ERROR_CODE_UNSPECIFIED';
  
  public const ERROR_CODE_INPUT_URL_NOT_FOUND = 'INPUT_URL_NOT_FOUND';
  
  public const ERROR_CODE_NO_AMP_URL = 'NO_AMP_URL';
  
  public const ERROR_CODE_APPLICATION_ERROR = 'APPLICATION_ERROR';
  
  public const ERROR_CODE_URL_IS_VALID_AMP = 'URL_IS_VALID_AMP';
  
  public const ERROR_CODE_URL_IS_INVALID_AMP = 'URL_IS_INVALID_AMP';
  
  public $errorCode;
  
  public $errorMessage;
  
  public $originalUrl;

  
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
  
  public function setOriginalUrl($originalUrl)
  {
    $this->originalUrl = $originalUrl;
  }
  
  public function getOriginalUrl()
  {
    return $this->originalUrl;
  }
}


class_alias(AmpUrlError::class, 'Google_Service_Acceleratedmobilepageurl_AmpUrlError');
