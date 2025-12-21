<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2SummaryResult extends \Google\Model
{
  
  public const CODE_TRANSFORMATION_RESULT_CODE_UNSPECIFIED = 'TRANSFORMATION_RESULT_CODE_UNSPECIFIED';
  
  public const CODE_SUCCESS = 'SUCCESS';
  
  public const CODE_ERROR = 'ERROR';
  
  public $code;
  
  public $count;
  
  public $details;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
}


class_alias(GooglePrivacyDlpV2SummaryResult::class, 'Google_Service_DLP_GooglePrivacyDlpV2SummaryResult');
