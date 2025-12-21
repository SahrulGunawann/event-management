<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSDataErrors extends \Google\Model
{
  
  public const ERROR_TYPE_ERROR_TYPE_UNSPECIFIED = 'ERROR_TYPE_UNSPECIFIED';
  
  public const ERROR_TYPE_UNSUPPORTED_AUDIO_FORMAT = 'UNSUPPORTED_AUDIO_FORMAT';
  
  public const ERROR_TYPE_FILE_EXTENSION_MISMATCH_WITH_AUDIO_FORMAT = 'FILE_EXTENSION_MISMATCH_WITH_AUDIO_FORMAT';
  
  public const ERROR_TYPE_FILE_TOO_LARGE = 'FILE_TOO_LARGE';
  
  public const ERROR_TYPE_MISSING_TRANSCRIPTION = 'MISSING_TRANSCRIPTION';
  
  public $count;
  
  public $errorType;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setErrorType($errorType)
  {
    $this->errorType = $errorType;
  }
  
  public function getErrorType()
  {
    return $this->errorType;
  }
}


class_alias(XPSDataErrors::class, 'Google_Service_CloudNaturalLanguage_XPSDataErrors');
