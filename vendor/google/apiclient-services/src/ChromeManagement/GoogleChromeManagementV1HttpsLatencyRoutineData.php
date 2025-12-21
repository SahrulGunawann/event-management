<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1HttpsLatencyRoutineData extends \Google\Model
{
  
  public const PROBLEM_HTTPS_LATENCY_PROBLEM_UNSPECIFIED = 'HTTPS_LATENCY_PROBLEM_UNSPECIFIED';
  
  public const PROBLEM_FAILED_DNS_RESOLUTIONS = 'FAILED_DNS_RESOLUTIONS';
  
  public const PROBLEM_FAILED_HTTPS_REQUESTS = 'FAILED_HTTPS_REQUESTS';
  
  public const PROBLEM_HIGH_LATENCY = 'HIGH_LATENCY';
  
  public const PROBLEM_VERY_HIGH_LATENCY = 'VERY_HIGH_LATENCY';
  
  public $latency;
  
  public $problem;

  
  public function setLatency($latency)
  {
    $this->latency = $latency;
  }
  
  public function getLatency()
  {
    return $this->latency;
  }
  
  public function setProblem($problem)
  {
    $this->problem = $problem;
  }
  
  public function getProblem()
  {
    return $this->problem;
  }
}


class_alias(GoogleChromeManagementV1HttpsLatencyRoutineData::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1HttpsLatencyRoutineData');
