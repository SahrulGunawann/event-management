<?php


namespace Google\Service\AccessContextManager;

class BasicLevel extends \Google\Collection
{
  
  public const COMBINING_FUNCTION_AND = 'AND';
  
  public const COMBINING_FUNCTION_OR = 'OR';
  protected $collection_key = 'conditions';
  
  public $combiningFunction;
  protected $conditionsType = Condition::class;
  protected $conditionsDataType = 'array';

  
  public function setCombiningFunction($combiningFunction)
  {
    $this->combiningFunction = $combiningFunction;
  }
  
  public function getCombiningFunction()
  {
    return $this->combiningFunction;
  }
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
}


class_alias(BasicLevel::class, 'Google_Service_AccessContextManager_BasicLevel');
