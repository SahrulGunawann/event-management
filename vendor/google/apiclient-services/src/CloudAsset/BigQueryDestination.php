<?php


namespace Google\Service\CloudAsset;

class BigQueryDestination extends \Google\Model
{
  
  public $dataset;
  
  public $force;
  protected $partitionSpecType = PartitionSpec::class;
  protected $partitionSpecDataType = '';
  
  public $separateTablesPerAssetType;
  
  public $table;

  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
  
  public function setPartitionSpec(PartitionSpec $partitionSpec)
  {
    $this->partitionSpec = $partitionSpec;
  }
  
  public function getPartitionSpec()
  {
    return $this->partitionSpec;
  }
  
  public function setSeparateTablesPerAssetType($separateTablesPerAssetType)
  {
    $this->separateTablesPerAssetType = $separateTablesPerAssetType;
  }
  
  public function getSeparateTablesPerAssetType()
  {
    return $this->separateTablesPerAssetType;
  }
  
  public function setTable($table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
}


class_alias(BigQueryDestination::class, 'Google_Service_CloudAsset_BigQueryDestination');
