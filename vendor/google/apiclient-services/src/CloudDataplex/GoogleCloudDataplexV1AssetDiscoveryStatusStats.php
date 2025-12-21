<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1AssetDiscoveryStatusStats extends \Google\Model
{
  
  public $dataItems;
  
  public $dataSize;
  
  public $filesets;
  
  public $tables;

  
  public function setDataItems($dataItems)
  {
    $this->dataItems = $dataItems;
  }
  
  public function getDataItems()
  {
    return $this->dataItems;
  }
  
  public function setDataSize($dataSize)
  {
    $this->dataSize = $dataSize;
  }
  
  public function getDataSize()
  {
    return $this->dataSize;
  }
  
  public function setFilesets($filesets)
  {
    $this->filesets = $filesets;
  }
  
  public function getFilesets()
  {
    return $this->filesets;
  }
  
  public function setTables($tables)
  {
    $this->tables = $tables;
  }
  
  public function getTables()
  {
    return $this->tables;
  }
}


class_alias(GoogleCloudDataplexV1AssetDiscoveryStatusStats::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1AssetDiscoveryStatusStats');
