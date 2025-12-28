<?php


namespace Google\Service\Dataflow;

class WorkerMessageCode extends \Google\Model
{
  
  public $code;
  
  public $parameters;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(WorkerMessageCode::class, 'Google_Service_Dataflow_WorkerMessageCode');
