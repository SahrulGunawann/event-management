<?php


namespace Google\Service\CloudDebugger;

class StackFrame extends \Google\Collection
{
  protected $collection_key = 'locals';
  protected $argumentsType = Variable::class;
  protected $argumentsDataType = 'array';
  
  public $function;
  protected $localsType = Variable::class;
  protected $localsDataType = 'array';
  protected $locationType = SourceLocation::class;
  protected $locationDataType = '';

  
  public function setArguments($arguments)
  {
    $this->arguments = $arguments;
  }
  
  public function getArguments()
  {
    return $this->arguments;
  }
  
  public function setFunction($function)
  {
    $this->function = $function;
  }
  
  public function getFunction()
  {
    return $this->function;
  }
  
  public function setLocals($locals)
  {
    $this->locals = $locals;
  }
  
  public function getLocals()
  {
    return $this->locals;
  }
  
  public function setLocation(SourceLocation $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(StackFrame::class, 'Google_Service_CloudDebugger_StackFrame');
