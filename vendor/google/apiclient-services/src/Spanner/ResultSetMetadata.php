<?php


namespace Google\Service\Spanner;

class ResultSetMetadata extends \Google\Model
{
  protected $rowTypeType = StructType::class;
  protected $rowTypeDataType = '';
  protected $transactionType = Transaction::class;
  protected $transactionDataType = '';
  protected $undeclaredParametersType = StructType::class;
  protected $undeclaredParametersDataType = '';

  
  public function setRowType(StructType $rowType)
  {
    $this->rowType = $rowType;
  }
  
  public function getRowType()
  {
    return $this->rowType;
  }
  
  public function setTransaction(Transaction $transaction)
  {
    $this->transaction = $transaction;
  }
  
  public function getTransaction()
  {
    return $this->transaction;
  }
  
  public function setUndeclaredParameters(StructType $undeclaredParameters)
  {
    $this->undeclaredParameters = $undeclaredParameters;
  }
  
  public function getUndeclaredParameters()
  {
    return $this->undeclaredParameters;
  }
}


class_alias(ResultSetMetadata::class, 'Google_Service_Spanner_ResultSetMetadata');
