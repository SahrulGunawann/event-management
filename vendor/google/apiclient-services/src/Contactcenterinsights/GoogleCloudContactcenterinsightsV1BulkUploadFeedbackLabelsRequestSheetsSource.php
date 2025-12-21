<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1BulkUploadFeedbackLabelsRequestSheetsSource extends \Google\Model
{
  
  public $spreadsheetUri;

  
  public function setSpreadsheetUri($spreadsheetUri)
  {
    $this->spreadsheetUri = $spreadsheetUri;
  }
  
  public function getSpreadsheetUri()
  {
    return $this->spreadsheetUri;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1BulkUploadFeedbackLabelsRequestSheetsSource::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1BulkUploadFeedbackLabelsRequestSheetsSource');
