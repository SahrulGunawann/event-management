<?php


namespace Google\Service\SaaSServiceManagement;

class FromMapping extends \Google\Model
{
  
  public $dependency;
  
  public $outputVariable;

  
  public function setDependency($dependency)
  {
    $this->dependency = $dependency;
  }
  
  public function getDependency()
  {
    return $this->dependency;
  }
  
  public function setOutputVariable($outputVariable)
  {
    $this->outputVariable = $outputVariable;
  }
  
  public function getOutputVariable()
  {
    return $this->outputVariable;
  }
}


class_alias(FromMapping::class, 'Google_Service_SaaSServiceManagement_FromMapping');
