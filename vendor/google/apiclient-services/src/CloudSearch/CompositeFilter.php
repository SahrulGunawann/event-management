<?php


namespace Google\Service\CloudSearch;

class CompositeFilter extends \Google\Collection
{
  
  public const LOGIC_OPERATOR_AND = 'AND';
  public const LOGIC_OPERATOR_OR = 'OR';
  
  public const LOGIC_OPERATOR_NOT = 'NOT';
  protected $collection_key = 'subFilters';
  
  public $logicOperator;
  protected $subFiltersType = Filter::class;
  protected $subFiltersDataType = 'array';

  
  public function setLogicOperator($logicOperator)
  {
    $this->logicOperator = $logicOperator;
  }
  
  public function getLogicOperator()
  {
    return $this->logicOperator;
  }
  
  public function setSubFilters($subFilters)
  {
    $this->subFilters = $subFilters;
  }
  
  public function getSubFilters()
  {
    return $this->subFilters;
  }
}


class_alias(CompositeFilter::class, 'Google_Service_CloudSearch_CompositeFilter');
