<?php


namespace Google\Service\AnalyticsHub;

class Routine extends \Google\Model
{
  
  public const ROUTINE_TYPE_ROUTINE_TYPE_UNSPECIFIED = 'ROUTINE_TYPE_UNSPECIFIED';
  
  public const ROUTINE_TYPE_TABLE_VALUED_FUNCTION = 'TABLE_VALUED_FUNCTION';
  
  public $definitionBody;
  
  public $routineType;

  
  public function setDefinitionBody($definitionBody)
  {
    $this->definitionBody = $definitionBody;
  }
  
  public function getDefinitionBody()
  {
    return $this->definitionBody;
  }
  
  public function setRoutineType($routineType)
  {
    $this->routineType = $routineType;
  }
  
  public function getRoutineType()
  {
    return $this->routineType;
  }
}


class_alias(Routine::class, 'Google_Service_AnalyticsHub_Routine');
