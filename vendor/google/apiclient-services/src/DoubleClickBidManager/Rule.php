<?php


namespace Google\Service\DoubleClickBidManager;

class Rule extends \Google\Collection
{
  protected $collection_key = 'disjunctiveMatchStatements';
  protected $disjunctiveMatchStatementsType = DisjunctiveMatchStatement::class;
  protected $disjunctiveMatchStatementsDataType = 'array';
  
  public $name;

  
  public function setDisjunctiveMatchStatements($disjunctiveMatchStatements)
  {
    $this->disjunctiveMatchStatements = $disjunctiveMatchStatements;
  }
  
  public function getDisjunctiveMatchStatements()
  {
    return $this->disjunctiveMatchStatements;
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


class_alias(Rule::class, 'Google_Service_DoubleClickBidManager_Rule');
