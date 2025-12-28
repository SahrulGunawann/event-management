<?php


namespace Google\Service\Dataflow;

class MetricStructuredName extends \Google\Model
{
  
  public $context;
  
  public $name;
  
  public $origin;

  
  public function setContext($context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrigin($origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
}


class_alias(MetricStructuredName::class, 'Google_Service_Dataflow_MetricStructuredName');
