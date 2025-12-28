<?php


namespace Google\Service\Appengine;

class ErrorHandler extends \Google\Model
{
  
  public const ERROR_CODE_ERROR_CODE_UNSPECIFIED = 'ERROR_CODE_UNSPECIFIED';
  
  public const ERROR_CODE_ERROR_CODE_DEFAULT = 'ERROR_CODE_DEFAULT';
  
  public const ERROR_CODE_ERROR_CODE_OVER_QUOTA = 'ERROR_CODE_OVER_QUOTA';
  
  public const ERROR_CODE_ERROR_CODE_DOS_API_DENIAL = 'ERROR_CODE_DOS_API_DENIAL';
  
  public const ERROR_CODE_ERROR_CODE_TIMEOUT = 'ERROR_CODE_TIMEOUT';
  
  public $errorCode;
  
  public $mimeType;
  
  public $staticFile;

  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setStaticFile($staticFile)
  {
    $this->staticFile = $staticFile;
  }
  
  public function getStaticFile()
  {
    return $this->staticFile;
  }
}


class_alias(ErrorHandler::class, 'Google_Service_Appengine_ErrorHandler');
