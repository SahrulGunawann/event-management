<?php


namespace Google\Service\Dfareporting;

class SortedDimension extends \Google\Model
{
  public const SORT_ORDER_ASCENDING = 'ASCENDING';
  public const SORT_ORDER_DESCENDING = 'DESCENDING';
  
  public $kind;
  
  public $name;
  
  public $sortOrder;

  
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
  
  public function setSortOrder($sortOrder)
  {
    $this->sortOrder = $sortOrder;
  }
  
  public function getSortOrder()
  {
    return $this->sortOrder;
  }
}


class_alias(SortedDimension::class, 'Google_Service_Dfareporting_SortedDimension');
