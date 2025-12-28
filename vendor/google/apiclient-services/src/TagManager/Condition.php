<?php


namespace Google\Service\TagManager;

class Condition extends \Google\Collection
{
  public const TYPE_conditionTypeUnspecified = 'conditionTypeUnspecified';
  public const TYPE_equals = 'equals';
  public const TYPE_contains = 'contains';
  public const TYPE_startsWith = 'startsWith';
  public const TYPE_endsWith = 'endsWith';
  public const TYPE_matchRegex = 'matchRegex';
  public const TYPE_greater = 'greater';
  public const TYPE_greaterOrEquals = 'greaterOrEquals';
  public const TYPE_less = 'less';
  public const TYPE_lessOrEquals = 'lessOrEquals';
  public const TYPE_cssSelector = 'cssSelector';
  public const TYPE_urlMatches = 'urlMatches';
  protected $collection_key = 'parameter';
  protected $parameterType = Parameter::class;
  protected $parameterDataType = 'array';
  
  public $type;

  
  public function setParameter($parameter)
  {
    $this->parameter = $parameter;
  }
  
  public function getParameter()
  {
    return $this->parameter;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Condition::class, 'Google_Service_TagManager_Condition');
