<?php


namespace Google\Service\BackupforGKE;

class TransformationRuleAction extends \Google\Model
{
  
  public const OP_OP_UNSPECIFIED = 'OP_UNSPECIFIED';
  
  public const OP_REMOVE = 'REMOVE';
  
  public const OP_MOVE = 'MOVE';
  
  public const OP_COPY = 'COPY';
  
  public const OP_ADD = 'ADD';
  
  public const OP_TEST = 'TEST';
  
  public const OP_REPLACE = 'REPLACE';
  
  public $fromPath;
  
  public $op;
  
  public $path;
  
  public $value;

  
  public function setFromPath($fromPath)
  {
    $this->fromPath = $fromPath;
  }
  
  public function getFromPath()
  {
    return $this->fromPath;
  }
  
  public function setOp($op)
  {
    $this->op = $op;
  }
  
  public function getOp()
  {
    return $this->op;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(TransformationRuleAction::class, 'Google_Service_BackupforGKE_TransformationRuleAction');
