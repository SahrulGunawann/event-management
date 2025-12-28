<?php


namespace Google\Service\Analytics;

class UnsampledReportDriveDownloadDetails extends \Google\Model
{
  
  public $documentId;

  
  public function setDocumentId($documentId)
  {
    $this->documentId = $documentId;
  }
  
  public function getDocumentId()
  {
    return $this->documentId;
  }
}


class_alias(UnsampledReportDriveDownloadDetails::class, 'Google_Service_Analytics_UnsampledReportDriveDownloadDetails');
