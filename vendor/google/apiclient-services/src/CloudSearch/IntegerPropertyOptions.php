<?php


namespace Google\Service\CloudSearch;

class IntegerPropertyOptions extends \Google\Model
{
  
  public const ORDERED_RANKING_NO_ORDER = 'NO_ORDER';
  
  public const ORDERED_RANKING_ASCENDING = 'ASCENDING';
  
  public const ORDERED_RANKING_DESCENDING = 'DESCENDING';
  protected $integerFacetingOptionsType = IntegerFacetingOptions::class;
  protected $integerFacetingOptionsDataType = '';
  
  public $maximumValue;
  
  public $minimumValue;
  protected $operatorOptionsType = IntegerOperatorOptions::class;
  protected $operatorOptionsDataType = '';
  
  public $orderedRanking;

  
  public function setIntegerFacetingOptions(IntegerFacetingOptions $integerFacetingOptions)
  {
    $this->integerFacetingOptions = $integerFacetingOptions;
  }
  
  public function getIntegerFacetingOptions()
  {
    return $this->integerFacetingOptions;
  }
  
  public function setMaximumValue($maximumValue)
  {
    $this->maximumValue = $maximumValue;
  }
  
  public function getMaximumValue()
  {
    return $this->maximumValue;
  }
  
  public function setMinimumValue($minimumValue)
  {
    $this->minimumValue = $minimumValue;
  }
  
  public function getMinimumValue()
  {
    return $this->minimumValue;
  }
  
  public function setOperatorOptions(IntegerOperatorOptions $operatorOptions)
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
}


class_alias(IntegerPropertyOptions::class, 'Google_Service_CloudSearch_IntegerPropertyOptions');
