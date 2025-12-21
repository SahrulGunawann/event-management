<?php


namespace Google\Service\SQLAdmin;

class ApiWarning extends \Google\Model
{
  
  public const CODE_SQL_API_WARNING_CODE_UNSPECIFIED = 'SQL_API_WARNING_CODE_UNSPECIFIED';
  
  public const CODE_REGION_UNREACHABLE = 'REGION_UNREACHABLE';
  
  public const CODE_MAX_RESULTS_EXCEEDS_LIMIT = 'MAX_RESULTS_EXCEEDS_LIMIT';
  
  public const CODE_COMPROMISED_CREDENTIALS = 'COMPROMISED_CREDENTIALS';
  
  public const CODE_INTERNAL_STATE_FAILURE = 'INTERNAL_STATE_FAILURE';
  
  public $code;
  
  public $message;
  
  public $region;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
}


class_alias(ApiWarning::class, 'Google_Service_SQLAdmin_ApiWarning');
