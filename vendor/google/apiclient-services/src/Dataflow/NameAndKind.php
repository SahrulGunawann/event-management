<?php


namespace Google\Service\Dataflow;

class NameAndKind extends \Google\Model
{
  
  public const KIND_INVALID = 'INVALID';
  
  public const KIND_SUM = 'SUM';
  
  public const KIND_MAX = 'MAX';
  
  public const KIND_MIN = 'MIN';
  
  public const KIND_MEAN = 'MEAN';
  
  public const KIND_OR = 'OR';
  
  public const KIND_AND = 'AND';
  
  public const KIND_SET = 'SET';
  
  public const KIND_DISTRIBUTION = 'DISTRIBUTION';
  
  public const KIND_LATEST_VALUE = 'LATEST_VALUE';
  
  public $kind;
  
  public $name;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(NameAndKind::class, 'Google_Service_Dataflow_NameAndKind');
