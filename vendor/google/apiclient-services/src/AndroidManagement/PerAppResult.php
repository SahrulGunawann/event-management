<?php


namespace Google\Service\AndroidManagement;

class PerAppResult extends \Google\Model
{
  
  public const CLEARING_RESULT_CLEARING_RESULT_UNSPECIFIED = 'CLEARING_RESULT_UNSPECIFIED';
  
  public const CLEARING_RESULT_SUCCESS = 'SUCCESS';
  
  public const CLEARING_RESULT_APP_NOT_FOUND = 'APP_NOT_FOUND';
  
  public const CLEARING_RESULT_APP_PROTECTED = 'APP_PROTECTED';
  
  public const CLEARING_RESULT_API_LEVEL = 'API_LEVEL';
  
  public $clearingResult;

  
  public function setClearingResult($clearingResult)
  {
    $this->clearingResult = $clearingResult;
  }
  
  public function getClearingResult()
  {
    return $this->clearingResult;
  }
}


class_alias(PerAppResult::class, 'Google_Service_AndroidManagement_PerAppResult');
