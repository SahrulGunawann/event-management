<?php


namespace Google\Service\Sheets;

class RefreshCancellationStatus extends \Google\Model
{
  
  public const ERROR_CODE_REFRESH_CANCELLATION_ERROR_CODE_UNSPECIFIED = 'REFRESH_CANCELLATION_ERROR_CODE_UNSPECIFIED';
  
  public const ERROR_CODE_EXECUTION_NOT_FOUND = 'EXECUTION_NOT_FOUND';
  
  public const ERROR_CODE_CANCEL_PERMISSION_DENIED = 'CANCEL_PERMISSION_DENIED';
  
  public const ERROR_CODE_QUERY_EXECUTION_COMPLETED = 'QUERY_EXECUTION_COMPLETED';
  
  public const ERROR_CODE_CONCURRENT_CANCELLATION = 'CONCURRENT_CANCELLATION';
  
  public const ERROR_CODE_CANCEL_OTHER_ERROR = 'CANCEL_OTHER_ERROR';
  
  public const STATE_REFRESH_CANCELLATION_STATE_UNSPECIFIED = 'REFRESH_CANCELLATION_STATE_UNSPECIFIED';
  
  public const STATE_CANCEL_SUCCEEDED = 'CANCEL_SUCCEEDED';
  
  public const STATE_CANCEL_FAILED = 'CANCEL_FAILED';
  
  public $errorCode;
  
  public $state;

  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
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


class_alias(RefreshCancellationStatus::class, 'Google_Service_Sheets_RefreshCancellationStatus');
