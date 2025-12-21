<?php


namespace Google\Service\SaaSServiceManagement;

class ToMapping extends \Google\Model
{
  
  public $dependency;
  
  public $ignoreForLookup;
  
  public $inputVariable;

  
  public function setDependency($dependency)
  {
    $this->dependency = $dependency;
  }
  
  public function getDependency()
  {
    return $this->dependency;
  }
  
  public function setIgnoreForLookup($ignoreForLookup)
  {
    $this->ignoreForLookup = $ignoreForLookup;
  }
  
  public function getIgnoreForLookup()
  {
    return $this->ignoreForLookup;
  }
  
  public function setInputVariable($inputVariable)
  {
    $this->inputVariable = $inputVariable;
  }
  
  public function getInputVariable()
  {
    return $this->inputVariable;
  }
}


class_alias(ToMapping::class, 'Google_Service_SaaSServiceManagement_ToMapping');
