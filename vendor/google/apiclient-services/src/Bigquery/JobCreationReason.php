<?php


namespace Google\Service\Bigquery;

class JobCreationReason extends \Google\Model
{
  
  public const CODE_CODE_UNSPECIFIED = 'CODE_UNSPECIFIED';
  
  public const CODE_REQUESTED = 'REQUESTED';
  
  public const CODE_LONG_RUNNING = 'LONG_RUNNING';
  
  public const CODE_LARGE_RESULTS = 'LARGE_RESULTS';
  
  public const CODE_OTHER = 'OTHER';
  
  public $code;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
}


class_alias(JobCreationReason::class, 'Google_Service_Bigquery_JobCreationReason');
