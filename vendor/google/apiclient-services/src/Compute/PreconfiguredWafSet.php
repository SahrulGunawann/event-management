<?php


namespace Google\Service\Compute;

class PreconfiguredWafSet extends \Google\Collection
{
  protected $collection_key = 'expressionSets';
  protected $expressionSetsType = WafExpressionSet::class;
  protected $expressionSetsDataType = 'array';

  
  public function setExpressionSets($expressionSets)
  {
    $this->expressionSets = $expressionSets;
  }
  
  public function getExpressionSets()
  {
    return $this->expressionSets;
  }
}


class_alias(PreconfiguredWafSet::class, 'Google_Service_Compute_PreconfiguredWafSet');
