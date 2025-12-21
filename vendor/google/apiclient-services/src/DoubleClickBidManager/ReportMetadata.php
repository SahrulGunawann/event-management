<?php


namespace Google\Service\DoubleClickBidManager;

class ReportMetadata extends \Google\Model
{
  
  public $googleCloudStoragePath;
  protected $reportDataEndDateType = Date::class;
  protected $reportDataEndDateDataType = '';
  protected $reportDataStartDateType = Date::class;
  protected $reportDataStartDateDataType = '';
  protected $statusType = ReportStatus::class;
  protected $statusDataType = '';

  
  public function setGoogleCloudStoragePath($googleCloudStoragePath)
  {
    $this->googleCloudStoragePath = $googleCloudStoragePath;
  }
  
  public function getGoogleCloudStoragePath()
  {
    return $this->googleCloudStoragePath;
  }
  
  public function setReportDataEndDate(Date $reportDataEndDate)
  {
    $this->reportDataEndDate = $reportDataEndDate;
  }
  
  public function getReportDataEndDate()
  {
    return $this->reportDataEndDate;
  }
  
  public function setReportDataStartDate(Date $reportDataStartDate)
  {
    $this->reportDataStartDate = $reportDataStartDate;
  }
  
  public function getReportDataStartDate()
  {
    return $this->reportDataStartDate;
  }
  
  public function setStatus(ReportStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(ReportMetadata::class, 'Google_Service_DoubleClickBidManager_ReportMetadata');
