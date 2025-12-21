<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1ReportResultsMetadata extends \Google\Model
{
  protected $dateRangeType = GoogleCloudChannelV1alpha1DateRange::class;
  protected $dateRangeDataType = '';
  protected $precedingDateRangeType = GoogleCloudChannelV1alpha1DateRange::class;
  protected $precedingDateRangeDataType = '';
  protected $reportType = GoogleCloudChannelV1alpha1Report::class;
  protected $reportDataType = '';
  
  public $rowCount;

  
  public function setDateRange(GoogleCloudChannelV1alpha1DateRange $dateRange)
  {
    $this->dateRange = $dateRange;
  }
  
  public function getDateRange()
  {
    return $this->dateRange;
  }
  
  public function setPrecedingDateRange(GoogleCloudChannelV1alpha1DateRange $precedingDateRange)
  {
    $this->precedingDateRange = $precedingDateRange;
  }
  
  public function getPrecedingDateRange()
  {
    return $this->precedingDateRange;
  }
  
  public function setReport(GoogleCloudChannelV1alpha1Report $report)
  {
    $this->report = $report;
  }
  
  public function getReport()
  {
    return $this->report;
  }
  
  public function setRowCount($rowCount)
  {
    $this->rowCount = $rowCount;
  }
  
  public function getRowCount()
  {
    return $this->rowCount;
  }
}


class_alias(GoogleCloudChannelV1alpha1ReportResultsMetadata::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1ReportResultsMetadata');
