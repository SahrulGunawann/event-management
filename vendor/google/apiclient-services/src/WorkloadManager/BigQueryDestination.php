<?php


namespace Google\Service\WorkloadManager;

class BigQueryDestination extends \Google\Model
{
  
  public $createNewResultsTable;
  
  public $destinationDataset;

  
  public function setCreateNewResultsTable($createNewResultsTable)
  {
    $this->createNewResultsTable = $createNewResultsTable;
  }
  
  public function getCreateNewResultsTable()
  {
    return $this->createNewResultsTable;
  }
  
  public function setDestinationDataset($destinationDataset)
  {
    $this->destinationDataset = $destinationDataset;
  }
  
  public function getDestinationDataset()
  {
    return $this->destinationDataset;
  }
}


class_alias(BigQueryDestination::class, 'Google_Service_WorkloadManager_BigQueryDestination');
