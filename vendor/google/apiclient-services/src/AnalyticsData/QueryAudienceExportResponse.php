<?php


namespace Google\Service\AnalyticsData;

class QueryAudienceExportResponse extends \Google\Collection
{
  protected $collection_key = 'audienceRows';
  protected $audienceExportType = AudienceExport::class;
  protected $audienceExportDataType = '';
  protected $audienceRowsType = V1betaAudienceRow::class;
  protected $audienceRowsDataType = 'array';
  
  public $rowCount;

  
  public function setAudienceExport(AudienceExport $audienceExport)
  {
    $this->audienceExport = $audienceExport;
  }
  
  public function getAudienceExport()
  {
    return $this->audienceExport;
  }
  
  public function setAudienceRows($audienceRows)
  {
    $this->audienceRows = $audienceRows;
  }
  
  public function getAudienceRows()
  {
    return $this->audienceRows;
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


class_alias(QueryAudienceExportResponse::class, 'Google_Service_AnalyticsData_QueryAudienceExportResponse');
