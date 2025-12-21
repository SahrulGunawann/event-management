<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsRequestSheetsDestination extends \Google\Model
{
  
  public $sheetTitle;
  
  public $spreadsheetUri;

  
  public function setSheetTitle($sheetTitle)
  {
    $this->sheetTitle = $sheetTitle;
  }
  
  public function getSheetTitle()
  {
    return $this->sheetTitle;
  }
  
  public function setSpreadsheetUri($spreadsheetUri)
  {
    $this->spreadsheetUri = $spreadsheetUri;
  }
  
  public function getSpreadsheetUri()
  {
    return $this->spreadsheetUri;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsRequestSheetsDestination::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsRequestSheetsDestination');
