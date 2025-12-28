<?php


namespace Google\Service\Firestore;

class CompositeFilter extends \Google\Collection
{
  
  public const OP_OPERATOR_UNSPECIFIED = 'OPERATOR_UNSPECIFIED';
  
  public const OP_AND = 'AND';
  
  public const OP_OR = 'OR';
  protected $collection_key = 'filters';
  protected $filtersType = Filter::class;
  protected $filtersDataType = 'array';
  
  public $op;

  
  public function setFilters($filters)
  {
    $this->filters = $filters;
  }
  
  public function getFilters()
  {
    return $this->filters;
  }
  
  public function setOp($op)
  {
    $this->op = $op;
  }
  
  public function getOp()
  {
    return $this->op;
  }
}


class_alias(CompositeFilter::class, 'Google_Service_Firestore_CompositeFilter');
