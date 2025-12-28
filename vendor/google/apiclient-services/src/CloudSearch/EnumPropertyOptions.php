<?php


namespace Google\Service\CloudSearch;

class EnumPropertyOptions extends \Google\Collection
{
  
  public const ORDERED_RANKING_NO_ORDER = 'NO_ORDER';
  
  public const ORDERED_RANKING_ASCENDING = 'ASCENDING';
  
  public const ORDERED_RANKING_DESCENDING = 'DESCENDING';
  protected $collection_key = 'possibleValues';
  protected $operatorOptionsType = EnumOperatorOptions::class;
  protected $operatorOptionsDataType = '';
  
  public $orderedRanking;
  protected $possibleValuesType = EnumValuePair::class;
  protected $possibleValuesDataType = 'array';

  
  public function setOperatorOptions(EnumOperatorOptions $operatorOptions)
  {
    $this->operatorOptions = $operatorOptions;
  }
  
  public function getOperatorOptions()
  {
    return $this->operatorOptions;
  }
  
  public function setOrderedRanking($orderedRanking)
  {
    $this->orderedRanking = $orderedRanking;
  }
  
  public function getOrderedRanking()
  {
    return $this->orderedRanking;
  }
  
  public function setPossibleValues($possibleValues)
  {
    $this->possibleValues = $possibleValues;
  }
  
  public function getPossibleValues()
  {
    return $this->possibleValues;
  }
}


class_alias(EnumPropertyOptions::class, 'Google_Service_CloudSearch_EnumPropertyOptions');
