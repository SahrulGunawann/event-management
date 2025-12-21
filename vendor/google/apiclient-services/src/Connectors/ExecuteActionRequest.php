<?php


namespace Google\Service\Connectors;

class ExecuteActionRequest extends \Google\Model
{
  
  public $parameters;

  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(ExecuteActionRequest::class, 'Google_Service_Connectors_ExecuteActionRequest');
