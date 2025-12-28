<?php


namespace Google\Service\CloudSearch;

class DataLossPreventionMetadata extends \Google\Model
{
  protected $dlpMessageScanRecordType = DlpMessageScanRecord::class;
  protected $dlpMessageScanRecordDataType = '';
  protected $dlpScanSummaryType = DlpScanSummary::class;
  protected $dlpScanSummaryDataType = '';
  
  public $warnAcknowledged;

  
  public function setDlpMessageScanRecord(DlpMessageScanRecord $dlpMessageScanRecord)
  {
    $this->dlpMessageScanRecord = $dlpMessageScanRecord;
  }
  
  public function getDlpMessageScanRecord()
  {
    return $this->dlpMessageScanRecord;
  }
  
  public function setDlpScanSummary(DlpScanSummary $dlpScanSummary)
  {
    $this->dlpScanSummary = $dlpScanSummary;
  }
  
  public function getDlpScanSummary()
  {
    return $this->dlpScanSummary;
  }
  
  public function setWarnAcknowledged($warnAcknowledged)
  {
    $this->warnAcknowledged = $warnAcknowledged;
  }
  
  public function getWarnAcknowledged()
  {
    return $this->warnAcknowledged;
  }
}


class_alias(DataLossPreventionMetadata::class, 'Google_Service_CloudSearch_DataLossPreventionMetadata');
