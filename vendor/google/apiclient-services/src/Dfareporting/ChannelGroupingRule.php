<?php


namespace Google\Service\Dfareporting;

class ChannelGroupingRule extends \Google\Collection
{
  protected $collection_key = 'disjunctiveMatchStatements';
  protected $disjunctiveMatchStatementsType = DisjunctiveMatchStatement::class;
  protected $disjunctiveMatchStatementsDataType = 'array';
  
  public $kind;
  
  public $name;

  
  public function setDisjunctiveMatchStatements($disjunctiveMatchStatements)
  {
    $this->disjunctiveMatchStatements = $disjunctiveMatchStatements;
  }
  
  public function getDisjunctiveMatchStatements()
  {
    return $this->disjunctiveMatchStatements;
  }
  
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


class_alias(ChannelGroupingRule::class, 'Google_Service_Dfareporting_ChannelGroupingRule');
