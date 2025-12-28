<?php


namespace Google\Service\DisplayVideo;

class CustomBiddingAlgorithmRulesError extends \Google\Model
{
  
  public const ERROR_CODE_ERROR_CODE_UNSPECIFIED = 'ERROR_CODE_UNSPECIFIED';
  
  public const ERROR_CODE_SYNTAX_ERROR = 'SYNTAX_ERROR';
  
  public const ERROR_CODE_CONSTRAINT_VIOLATION_ERROR = 'CONSTRAINT_VIOLATION_ERROR';
  
  public const ERROR_CODE_INTERNAL_ERROR = 'INTERNAL_ERROR';
  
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


class_alias(CustomBiddingAlgorithmRulesError::class, 'Google_Service_DisplayVideo_CustomBiddingAlgorithmRulesError');
