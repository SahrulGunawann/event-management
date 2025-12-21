<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1BigQueryDateShardedSpec extends \Google\Model
{
  
  public $dataset;
  
  public $latestShardResource;
  
  public $shardCount;
  
  public $tablePrefix;

  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setLatestShardResource($latestShardResource)
  {
    $this->latestShardResource = $latestShardResource;
  }
  
  public function getLatestShardResource()
  {
    return $this->latestShardResource;
  }
  
  public function setShardCount($shardCount)
  {
    $this->shardCount = $shardCount;
  }
  
  public function getShardCount()
  {
    return $this->shardCount;
  }
  
  public function setTablePrefix($tablePrefix)
  {
    $this->tablePrefix = $tablePrefix;
  }
  
  public function getTablePrefix()
  {
    return $this->tablePrefix;
  }
}


class_alias(GoogleCloudDatacatalogV1BigQueryDateShardedSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1BigQueryDateShardedSpec');
