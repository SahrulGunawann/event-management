<?php


namespace Google\Service\Bigquery;

class IndexPruningStats extends \Google\Model
{
  protected $baseTableType = TableReference::class;
  protected $baseTableDataType = '';
  
  public $indexId;
  
  public $postIndexPruningParallelInputCount;
  
  public $preIndexPruningParallelInputCount;

  
  public function setBaseTable(TableReference $baseTable)
  {
    $this->baseTable = $baseTable;
  }
  
  public function getBaseTable()
  {
    return $this->baseTable;
  }
  
  public function setIndexId($indexId)
  {
    $this->indexId = $indexId;
  }
  
  public function getIndexId()
  {
    return $this->indexId;
  }
  
  public function setPostIndexPruningParallelInputCount($postIndexPruningParallelInputCount)
  {
    $this->postIndexPruningParallelInputCount = $postIndexPruningParallelInputCount;
  }
  
  public function getPostIndexPruningParallelInputCount()
  {
    return $this->postIndexPruningParallelInputCount;
  }
  
  public function setPreIndexPruningParallelInputCount($preIndexPruningParallelInputCount)
  {
    $this->preIndexPruningParallelInputCount = $preIndexPruningParallelInputCount;
  }
  
  public function getPreIndexPruningParallelInputCount()
  {
    return $this->preIndexPruningParallelInputCount;
  }
}


class_alias(IndexPruningStats::class, 'Google_Service_Bigquery_IndexPruningStats');
