<?php


namespace Google\Service\Logging;

class TailLogEntriesResponse extends \Google\Collection
{
  protected $collection_key = 'suppressionInfo';
  protected $entriesType = LogEntry::class;
  protected $entriesDataType = 'array';
  protected $suppressionInfoType = SuppressionInfo::class;
  protected $suppressionInfoDataType = 'array';

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
  
  public function setSuppressionInfo($suppressionInfo)
  {
    $this->suppressionInfo = $suppressionInfo;
  }
  
  public function getSuppressionInfo()
  {
    return $this->suppressionInfo;
  }
}


class_alias(TailLogEntriesResponse::class, 'Google_Service_Logging_TailLogEntriesResponse');
