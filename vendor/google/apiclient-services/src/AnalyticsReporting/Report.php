<?php


namespace Google\Service\AnalyticsReporting;

class Report extends \Google\Model
{
  protected $columnHeaderType = ColumnHeader::class;
  protected $columnHeaderDataType = '';
  protected $dataType = ReportData::class;
  protected $dataDataType = '';
  
  public $nextPageToken;

  
  public function setColumnHeader(ColumnHeader $columnHeader)
  {
    $this->columnHeader = $columnHeader;
  }
  
  public function getColumnHeader()
  {
    return $this->columnHeader;
  }
  
  public function setData(ReportData $data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(Report::class, 'Google_Service_AnalyticsReporting_Report');
