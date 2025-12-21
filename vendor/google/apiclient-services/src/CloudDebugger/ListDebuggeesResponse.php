<?php


namespace Google\Service\CloudDebugger;

class ListDebuggeesResponse extends \Google\Collection
{
  protected $collection_key = 'debuggees';
  protected $debuggeesType = Debuggee::class;
  protected $debuggeesDataType = 'array';

  
  public function setDebuggees($debuggees)
  {
    $this->debuggees = $debuggees;
  }
  
  public function getDebuggees()
  {
    return $this->debuggees;
  }
}


class_alias(ListDebuggeesResponse::class, 'Google_Service_CloudDebugger_ListDebuggeesResponse');
