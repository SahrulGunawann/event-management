<?php


namespace Google\Service\Script;

class ListScriptProcessesResponse extends \Google\Collection
{
  protected $collection_key = 'processes';
  
  public $nextPageToken;
  protected $processesType = GoogleAppsScriptTypeProcess::class;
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


class_alias(ListScriptProcessesResponse::class, 'Google_Service_Script_ListScriptProcessesResponse');
