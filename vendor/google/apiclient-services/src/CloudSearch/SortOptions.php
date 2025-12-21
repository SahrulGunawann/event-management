<?php


namespace Google\Service\CloudSearch;

class SortOptions extends \Google\Model
{
  public const SORT_ORDER_ASCENDING = 'ASCENDING';
  public const SORT_ORDER_DESCENDING = 'DESCENDING';
  
  public $operatorName;
  
  public $sortOrder;

  
  public function setOperatorName($operatorName)
  {
    $this->operatorName = $operatorName;
  }
  
  public function getOperatorName()
  {
    return $this->operatorName;
  }
  
  public function setSortOrder($sortOrder)
  {
    $this->sortOrder = $sortOrder;
  }
  
  public function getSortOrder()
  {
    return $this->sortOrder;
  }
}


class_alias(SortOptions::class, 'Google_Service_CloudSearch_SortOptions');
