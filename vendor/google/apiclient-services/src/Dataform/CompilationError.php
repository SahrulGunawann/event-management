<?php


namespace Google\Service\Dataform;

class CompilationError extends \Google\Model
{
  protected $actionTargetType = Target::class;
  protected $actionTargetDataType = '';
  
  public $message;
  
  public $path;
  
  public $stack;

  
  public function setActionTarget(Target $actionTarget)
  {
    $this->actionTarget = $actionTarget;
  }
  
  public function getActionTarget()
  {
    return $this->actionTarget;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setStack($stack)
  {
    $this->stack = $stack;
  }
  
  public function getStack()
  {
    return $this->stack;
  }
}


class_alias(CompilationError::class, 'Google_Service_Dataform_CompilationError');
