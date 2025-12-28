<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2LogEntry extends \Google\Model
{
  protected $cloudLoggingEntryType = GoogleCloudSecuritycenterV2CloudLoggingEntry::class;
  protected $cloudLoggingEntryDataType = '';

  
  public function setCloudLoggingEntry(GoogleCloudSecuritycenterV2CloudLoggingEntry $cloudLoggingEntry)
  {
    $this->cloudLoggingEntry = $cloudLoggingEntry;
  }
  
  public function getCloudLoggingEntry()
  {
    return $this->cloudLoggingEntry;
  }
}


class_alias(GoogleCloudSecuritycenterV2LogEntry::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2LogEntry');
