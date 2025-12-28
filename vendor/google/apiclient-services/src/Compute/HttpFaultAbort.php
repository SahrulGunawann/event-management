<?php


namespace Google\Service\Compute;

class HttpFaultAbort extends \Google\Model
{
  
  public $httpStatus;
  
  public $percentage;

  
  public function setHttpStatus($httpStatus)
  {
    $this->httpStatus = $httpStatus;
  }
  
  public function getHttpStatus()
  {
    return $this->httpStatus;
  }
  public function setPercentage($percentage)
  {
    $this->percentage = $percentage;
  }
  public function getPercentage()
  {
    return $this->percentage;
  }
}


class_alias(HttpFaultAbort::class, 'Google_Service_Compute_HttpFaultAbort');
