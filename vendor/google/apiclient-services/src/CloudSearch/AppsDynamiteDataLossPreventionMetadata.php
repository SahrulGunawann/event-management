<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteDataLossPreventionMetadata extends \Google\Model
{
  protected $dlpScanSummaryType = AppsDynamiteBackendDlpScanSummary::class;
  protected $dlpScanSummaryDataType = '';
  
  public $warnAcknowledged;

  
  public function setDlpScanSummary(AppsDynamiteBackendDlpScanSummary $dlpScanSummary)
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


class_alias(AppsDynamiteDataLossPreventionMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteDataLossPreventionMetadata');
