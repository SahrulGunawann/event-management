<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataDiscoveryResultScanStatistics extends \Google\Model
{
  
  public $dataProcessedBytes;
  
  public $filesExcluded;
  
  public $filesetsCreated;
  
  public $filesetsDeleted;
  
  public $filesetsUpdated;
  
  public $scannedFileCount;
  
  public $tablesCreated;
  
  public $tablesDeleted;
  
  public $tablesUpdated;

  
  public function setDataProcessedBytes($dataProcessedBytes)
  {
    $this->dataProcessedBytes = $dataProcessedBytes;
  }
  
  public function getDataProcessedBytes()
  {
    return $this->dataProcessedBytes;
  }
  
  public function setFilesExcluded($filesExcluded)
  {
    $this->filesExcluded = $filesExcluded;
  }
  
  public function getFilesExcluded()
  {
    return $this->filesExcluded;
  }
  
  public function setFilesetsCreated($filesetsCreated)
  {
    $this->filesetsCreated = $filesetsCreated;
  }
  
  public function getFilesetsCreated()
  {
    return $this->filesetsCreated;
  }
  
  public function setFilesetsDeleted($filesetsDeleted)
  {
    $this->filesetsDeleted = $filesetsDeleted;
  }
  
  public function getFilesetsDeleted()
  {
    return $this->filesetsDeleted;
  }
  
  public function setFilesetsUpdated($filesetsUpdated)
  {
    $this->filesetsUpdated = $filesetsUpdated;
  }
  
  public function getFilesetsUpdated()
  {
    return $this->filesetsUpdated;
  }
  
  public function setScannedFileCount($scannedFileCount)
  {
    $this->scannedFileCount = $scannedFileCount;
  }
  
  public function getScannedFileCount()
  {
    return $this->scannedFileCount;
  }
  
  public function setTablesCreated($tablesCreated)
  {
    $this->tablesCreated = $tablesCreated;
  }
  
  public function getTablesCreated()
  {
    return $this->tablesCreated;
  }
  
  public function setTablesDeleted($tablesDeleted)
  {
    $this->tablesDeleted = $tablesDeleted;
  }
  
  public function getTablesDeleted()
  {
    return $this->tablesDeleted;
  }
  
  public function setTablesUpdated($tablesUpdated)
  {
    $this->tablesUpdated = $tablesUpdated;
  }
  
  public function getTablesUpdated()
  {
    return $this->tablesUpdated;
  }
}


class_alias(GoogleCloudDataplexV1DataDiscoveryResultScanStatistics::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataDiscoveryResultScanStatistics');
