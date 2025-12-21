<?php


namespace Google\Service\ContainerAnalysis;

class Layer extends \Google\Model
{
  
  public $arguments;
  
  public $directive;

  
  public function setArguments($arguments)
  {
    $this->arguments = $arguments;
  }
  
  public function getArguments()
  {
    return $this->arguments;
  }
  
  public function setDirective($directive)
  {
    $this->directive = $directive;
  }
  
  public function getDirective()
  {
    return $this->directive;
  }
}


class_alias(Layer::class, 'Google_Service_ContainerAnalysis_Layer');
