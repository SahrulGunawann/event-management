<?php


namespace Google\Service\Bigquery;

class JoinRestrictionPolicy extends \Google\Collection
{
  
  public const JOIN_CONDITION_JOIN_CONDITION_UNSPECIFIED = 'JOIN_CONDITION_UNSPECIFIED';
  
  public const JOIN_CONDITION_JOIN_ANY = 'JOIN_ANY';
  
  public const JOIN_CONDITION_JOIN_ALL = 'JOIN_ALL';
  
  public const JOIN_CONDITION_JOIN_NOT_REQUIRED = 'JOIN_NOT_REQUIRED';
  
  public const JOIN_CONDITION_JOIN_BLOCKED = 'JOIN_BLOCKED';
  protected $collection_key = 'joinAllowedColumns';
  
  public $joinAllowedColumns;
  
  public $joinCondition;

  
  public function setJoinAllowedColumns($joinAllowedColumns)
  {
    $this->joinAllowedColumns = $joinAllowedColumns;
  }
  
  public function getJoinAllowedColumns()
  {
    return $this->joinAllowedColumns;
  }
  
  public function setJoinCondition($joinCondition)
  {
    $this->joinCondition = $joinCondition;
  }
  
  public function getJoinCondition()
  {
    return $this->joinCondition;
  }
}


class_alias(JoinRestrictionPolicy::class, 'Google_Service_Bigquery_JoinRestrictionPolicy');
