<?php


namespace Google\Service\Bigquery;

class PartitioningDefinition extends \Google\Collection
{
  protected $collection_key = 'partitionedColumn';
  protected $partitionedColumnType = PartitionedColumn::class;
  protected $partitionedColumnDataType = 'array';

  
  public function setPartitionedColumn($partitionedColumn)
  {
    $this->partitionedColumn = $partitionedColumn;
  }
  
  public function getPartitionedColumn()
  {
    return $this->partitionedColumn;
  }
}


class_alias(PartitioningDefinition::class, 'Google_Service_Bigquery_PartitioningDefinition');
