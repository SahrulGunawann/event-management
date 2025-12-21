<?php


namespace Google\Service\CloudSearch;

class DlpMessageScanRecord extends \Google\Model
{
  protected $attachmentScanSummaryType = DlpScanSummary::class;
  protected $attachmentScanSummaryDataType = '';
  protected $dlpActionType = DlpAction::class;
  protected $dlpActionDataType = '';
  protected $messageScanSummaryType = DlpScanSummary::class;
  protected $messageScanSummaryDataType = '';
  
  public $scanOutcome;

  
  public function setAttachmentScanSummary(DlpScanSummary $attachmentScanSummary)
  {
    $this->attachmentScanSummary = $attachmentScanSummary;
  }
  
  public function getAttachmentScanSummary()
  {
    return $this->attachmentScanSummary;
  }
  
  public function setDlpAction(DlpAction $dlpAction)
  {
    $this->dlpAction = $dlpAction;
  }
  
  public function getDlpAction()
  {
    return $this->dlpAction;
  }
  
  public function setMessageScanSummary(DlpScanSummary $messageScanSummary)
  {
    $this->messageScanSummary = $messageScanSummary;
  }
  
  public function getMessageScanSummary()
  {
    return $this->messageScanSummary;
  }
  
  public function setScanOutcome($scanOutcome)
  {
    $this->scanOutcome = $scanOutcome;
  }
  
  public function getScanOutcome()
  {
    return $this->scanOutcome;
  }
}


class_alias(DlpMessageScanRecord::class, 'Google_Service_CloudSearch_DlpMessageScanRecord');
