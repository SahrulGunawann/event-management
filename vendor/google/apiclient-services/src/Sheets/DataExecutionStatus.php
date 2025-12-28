<?php


namespace Google\Service\Sheets;

class DataExecutionStatus extends \Google\Model
{
  
  public const ERROR_CODE_DATA_EXECUTION_ERROR_CODE_UNSPECIFIED = 'DATA_EXECUTION_ERROR_CODE_UNSPECIFIED';
  
  public const ERROR_CODE_TIMED_OUT = 'TIMED_OUT';
  
  public const ERROR_CODE_TOO_MANY_ROWS = 'TOO_MANY_ROWS';
  
  public const ERROR_CODE_TOO_MANY_COLUMNS = 'TOO_MANY_COLUMNS';
  
  public const ERROR_CODE_TOO_MANY_CELLS = 'TOO_MANY_CELLS';
  
  public const ERROR_CODE_ENGINE = 'ENGINE';
  
  public const ERROR_CODE_PARAMETER_INVALID = 'PARAMETER_INVALID';
  
  public const ERROR_CODE_UNSUPPORTED_DATA_TYPE = 'UNSUPPORTED_DATA_TYPE';
  
  public const ERROR_CODE_DUPLICATE_COLUMN_NAMES = 'DUPLICATE_COLUMN_NAMES';
  
  public const ERROR_CODE_INTERRUPTED = 'INTERRUPTED';
  
  public const ERROR_CODE_CONCURRENT_QUERY = 'CONCURRENT_QUERY';
  
  public const ERROR_CODE_OTHER = 'OTHER';
  
  public const ERROR_CODE_TOO_MANY_CHARS_PER_CELL = 'TOO_MANY_CHARS_PER_CELL';
  
  public const ERROR_CODE_DATA_NOT_FOUND = 'DATA_NOT_FOUND';
  
  public const ERROR_CODE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const ERROR_CODE_MISSING_COLUMN_ALIAS = 'MISSING_COLUMN_ALIAS';
  
  public const ERROR_CODE_OBJECT_NOT_FOUND = 'OBJECT_NOT_FOUND';
  
  public const ERROR_CODE_OBJECT_IN_ERROR_STATE = 'OBJECT_IN_ERROR_STATE';
  
  public const ERROR_CODE_OBJECT_SPEC_INVALID = 'OBJECT_SPEC_INVALID';
  
  public const ERROR_CODE_DATA_EXECUTION_CANCELLED = 'DATA_EXECUTION_CANCELLED';
  
  public const STATE_DATA_EXECUTION_STATE_UNSPECIFIED = 'DATA_EXECUTION_STATE_UNSPECIFIED';
  
  public const STATE_NOT_STARTED = 'NOT_STARTED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public $errorCode;
  
  public $errorMessage;
  
  public $lastRefreshTime;
  
  public $state;

  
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
  
  public function setLastRefreshTime($lastRefreshTime)
  {
    $this->lastRefreshTime = $lastRefreshTime;
  }
  
  public function getLastRefreshTime()
  {
    return $this->lastRefreshTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(DataExecutionStatus::class, 'Google_Service_Sheets_DataExecutionStatus');
