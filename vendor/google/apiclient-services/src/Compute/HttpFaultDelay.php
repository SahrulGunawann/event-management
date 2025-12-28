<?php


namespace Google\Service\Compute;

class HttpFaultDelay extends \Google\Model
{
  protected $fixedDelayType = Duration::class;
  protected $fixedDelayDataType = '';
  
  public $percentage;

  
  public function setFixedDelay(Duration $fixedDelay)
  {
    $this->fixedDelay = $fixedDelay;
  }
  
  public function getFixedDelay()
  {
    return $this->fixedDelay;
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


class_alias(HttpFaultDelay::class, 'Google_Service_Compute_HttpFaultDelay');
