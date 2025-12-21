<?php


namespace Google\Service\Connectors;

class ExecuteToolRequest extends \Google\Model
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


class_alias(ExecuteToolRequest::class, 'Google_Service_Connectors_ExecuteToolRequest');
