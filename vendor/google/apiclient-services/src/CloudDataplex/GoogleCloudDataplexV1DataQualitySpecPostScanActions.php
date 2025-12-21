<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualitySpecPostScanActions extends \Google\Model
{
  protected $bigqueryExportType = GoogleCloudDataplexV1DataQualitySpecPostScanActionsBigQueryExport::class;
  protected $bigqueryExportDataType = '';
  protected $notificationReportType = GoogleCloudDataplexV1DataQualitySpecPostScanActionsNotificationReport::class;
  protected $notificationReportDataType = '';

  
  public function setBigqueryExport(GoogleCloudDataplexV1DataQualitySpecPostScanActionsBigQueryExport $bigqueryExport)
  {
    $this->bigqueryExport = $bigqueryExport;
  }
  
  public function getBigqueryExport()
  {
    return $this->bigqueryExport;
  }
  
  public function setNotificationReport(GoogleCloudDataplexV1DataQualitySpecPostScanActionsNotificationReport $notificationReport)
  {
    $this->notificationReport = $notificationReport;
  }
  
  public function getNotificationReport()
  {
    return $this->notificationReport;
  }
}


class_alias(GoogleCloudDataplexV1DataQualitySpecPostScanActions::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualitySpecPostScanActions');
