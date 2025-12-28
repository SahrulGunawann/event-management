<?php


namespace Google\Service\Bigquery;

class StoredColumnsUsage extends \Google\Collection
{
  protected $collection_key = 'storedColumnsUnusedReasons';
  protected $baseTableType = TableReference::class;
  protected $baseTableDataType = '';
  
  public $isQueryAccelerated;
  protected $storedColumnsUnusedReasonsType = StoredColumnsUnusedReason::class;
  protected $storedColumnsUnusedReasonsDataType = 'array';

  
  public function setBaseTable(TableReference $baseTable)
  {
    $this->baseTable = $baseTable;
  }
  
  public function getBaseTable()
  {
    return $this->baseTable;
  }
  
  public function setIsQueryAccelerated($isQueryAccelerated)
  {
    $this->isQueryAccelerated = $isQueryAccelerated;
  }
  
  public function getIsQueryAccelerated()
  {
    return $this->isQueryAccelerated;
  }
  
  public function setStoredColumnsUnusedReasons($storedColumnsUnusedReasons)
  {
    $this->storedColumnsUnusedReasons = $storedColumnsUnusedReasons;
  }
  
  public function getStoredColumnsUnusedReasons()
  {
    return $this->storedColumnsUnusedReasons;
  }
}


class_alias(StoredColumnsUsage::class, 'Google_Service_Bigquery_StoredColumnsUsage');
