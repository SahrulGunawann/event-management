<?php


namespace Google\Service\Compute;

class HttpFaultInjection extends \Google\Model
{
  protected $abortType = HttpFaultAbort::class;
  protected $abortDataType = '';
  protected $delayType = HttpFaultDelay::class;
  protected $delayDataType = '';

  
  public function setAbort(HttpFaultAbort $abort)
  {
    $this->abort = $abort;
  }
  
  public function getAbort()
  {
    return $this->abort;
  }
  
  public function setDelay(HttpFaultDelay $delay)
  {
    $this->delay = $delay;
  }
  
  public function getDelay()
  {
    return $this->delay;
  }
}


class_alias(HttpFaultInjection::class, 'Google_Service_Compute_HttpFaultInjection');
