<?php


namespace Google\Service\Compute;

class WafExpressionSet extends \Google\Collection
{
  protected $collection_key = 'expressions';
  
  public $aliases;
  protected $expressionsType = WafExpressionSetExpression::class;
  protected $expressionsDataType = 'array';
  
  public $id;

  
  public function setAliases($aliases)
  {
    $this->aliases = $aliases;
  }
  
  public function getAliases()
  {
    return $this->aliases;
  }
  
  public function setExpressions($expressions)
  {
    $this->expressions = $expressions;
  }
  
  public function getExpressions()
  {
    return $this->expressions;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(WafExpressionSet::class, 'Google_Service_Compute_WafExpressionSet');
