<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CountPrintJobsByPrinterResponse extends \Google\Collection
{
  protected $collection_key = 'printerReports';
  
  public $nextPageToken;
  protected $printerReportsType = GoogleChromeManagementV1PrinterReport::class;
  protected $printerReportsDataType = 'array';
  
  public $totalSize;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPrinterReports($printerReports)
  {
    $this->printerReports = $printerReports;
  }
  
  public function getPrinterReports()
  {
    return $this->printerReports;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(GoogleChromeManagementV1CountPrintJobsByPrinterResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CountPrintJobsByPrinterResponse');
