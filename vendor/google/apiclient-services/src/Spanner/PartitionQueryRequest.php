<?php


namespace Google\Service\Spanner;

class PartitionQueryRequest extends \Google\Model
{
  protected $paramTypesType = Type::class;
  protected $paramTypesDataType = 'map';
  
  public $params;
  protected $partitionOptionsType = PartitionOptions::class;
  protected $partitionOptionsDataType = '';
  
  public $sql;
  protected $transactionType = TransactionSelector::class;
  protected $transactionDataType = '';

  
  public function setParamTypes($paramTypes)
  {
    $this->paramTypes = $paramTypes;
  }
  
  public function getParamTypes()
  {
    return $this->paramTypes;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setPartitionOptions(PartitionOptions $partitionOptions)
  {
    $this->partitionOptions = $partitionOptions;
  }
  
  public function getPartitionOptions()
  {
    return $this->partitionOptions;
  }
  
  public function setSql($sql)
  {
    $this->sql = $sql;
  }
  
  public function getSql()
  {
    return $this->sql;
  }
  
  public function setTransaction(TransactionSelector $transaction)
  {
    $this->transaction = $transaction;
  }
  
  public function getTransaction()
  {
    return $this->transaction;
  }
}


class_alias(PartitionQueryRequest::class, 'Google_Service_Spanner_PartitionQueryRequest');
