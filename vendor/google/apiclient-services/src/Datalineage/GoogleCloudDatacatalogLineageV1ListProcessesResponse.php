<?php


namespace Google\Service\Datalineage;

class GoogleCloudDatacatalogLineageV1ListProcessesResponse extends \Google\Collection
{
  protected $collection_key = 'processes';
  
  public $nextPageToken;
  protected $processesType = GoogleCloudDatacatalogLineageV1Process::class;
  protected $processesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProcesses($processes)
  {
    $this->processes = $processes;
  }
  
  public function getProcesses()
  {
    return $this->processes;
  }
}


class_alias(GoogleCloudDatacatalogLineageV1ListProcessesResponse::class, 'Google_Service_Datalineage_GoogleCloudDatacatalogLineageV1ListProcessesResponse');
