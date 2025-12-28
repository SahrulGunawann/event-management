<?php


namespace Google\Service\Bigquery;

class DataSplitResult extends \Google\Model
{
  protected $evaluationTableType = TableReference::class;
  protected $evaluationTableDataType = '';
  protected $testTableType = TableReference::class;
  protected $testTableDataType = '';
  protected $trainingTableType = TableReference::class;
  protected $trainingTableDataType = '';

  
  public function setEvaluationTable(TableReference $evaluationTable)
  {
    $this->evaluationTable = $evaluationTable;
  }
  
  public function getEvaluationTable()
  {
    return $this->evaluationTable;
  }
  
  public function setTestTable(TableReference $testTable)
  {
    $this->testTable = $testTable;
  }
  
  public function getTestTable()
  {
    return $this->testTable;
  }
  
  public function setTrainingTable(TableReference $trainingTable)
  {
    $this->trainingTable = $trainingTable;
  }
  
  public function getTrainingTable()
  {
    return $this->trainingTable;
  }
}


class_alias(DataSplitResult::class, 'Google_Service_Bigquery_DataSplitResult');
