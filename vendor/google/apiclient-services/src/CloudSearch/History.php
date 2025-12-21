<?php


namespace Google\Service\CloudSearch;

class History extends \Google\Collection
{
  protected $collection_key = 'record';
  protected $recordType = HistoryRecord::class;
  protected $recordDataType = 'array';

  
  public function setRecord($record)
  {
    $this->record = $record;
  }
  
  public function getRecord()
  {
    return $this->record;
  }
}


class_alias(History::class, 'Google_Service_CloudSearch_History');
