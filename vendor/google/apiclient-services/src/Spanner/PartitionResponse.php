<?php


namespace Google\Service\Spanner;

class PartitionResponse extends \Google\Collection
{
  protected $collection_key = 'partitions';
  protected $partitionsType = Partition::class;
  protected $partitionsDataType = 'array';
  protected $transactionType = Transaction::class;
  protected $transactionDataType = '';

  
  public function setPartitions($partitions)
  {
    $this->partitions = $partitions;
  }
  
  public function getPartitions()
  {
    return $this->partitions;
  }
  
  public function setTransaction(Transaction $transaction)
  {
    $this->transaction = $transaction;
  }
  
  public function getTransaction()
  {
    return $this->transaction;
  }
}


class_alias(PartitionResponse::class, 'Google_Service_Spanner_PartitionResponse');
