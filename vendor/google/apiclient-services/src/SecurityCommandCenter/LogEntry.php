<?php


namespace Google\Service\SecurityCommandCenter;

class LogEntry extends \Google\Model
{
  protected $cloudLoggingEntryType = CloudLoggingEntry::class;
  protected $cloudLoggingEntryDataType = '';

  
  public function setCloudLoggingEntry(CloudLoggingEntry $cloudLoggingEntry)
  {
    $this->cloudLoggingEntry = $cloudLoggingEntry;
  }
  
  public function getCloudLoggingEntry()
  {
    return $this->cloudLoggingEntry;
  }
}


class_alias(LogEntry::class, 'Google_Service_SecurityCommandCenter_LogEntry');
