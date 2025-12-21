<?php


namespace Google\Service\DoubleClickBidManager;

class ReportFailure extends \Google\Model
{
  
  public $errorCode;

  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
}


class_alias(ReportFailure::class, 'Google_Service_DoubleClickBidManager_ReportFailure');
