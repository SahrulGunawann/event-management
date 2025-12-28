<?php


namespace Google\Service\NetworkManagement;

class Trace extends \Google\Collection
{
  protected $collection_key = 'steps';
  protected $endpointInfoType = EndpointInfo::class;
  protected $endpointInfoDataType = '';
  
  public $forwardTraceId;
  protected $stepsType = Step::class;
  protected $stepsDataType = 'array';

  
  public function setEndpointInfo(EndpointInfo $endpointInfo)
  {
    $this->endpointInfo = $endpointInfo;
  }
  
  public function getEndpointInfo()
  {
    return $this->endpointInfo;
  }
  
  public function setForwardTraceId($forwardTraceId)
  {
    $this->forwardTraceId = $forwardTraceId;
  }
  
  public function getForwardTraceId()
  {
    return $this->forwardTraceId;
  }
  
  public function setSteps($steps)
  {
    $this->steps = $steps;
  }
  
  public function getSteps()
  {
    return $this->steps;
  }
}


class_alias(Trace::class, 'Google_Service_NetworkManagement_Trace');
