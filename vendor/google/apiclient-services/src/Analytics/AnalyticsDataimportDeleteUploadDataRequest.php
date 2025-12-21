<?php


namespace Google\Service\Analytics;

class AnalyticsDataimportDeleteUploadDataRequest extends \Google\Collection
{
  protected $collection_key = 'customDataImportUids';
  
  public $customDataImportUids;

  
  public function setCustomDataImportUids($customDataImportUids)
  {
    $this->customDataImportUids = $customDataImportUids;
  }
  
  public function getCustomDataImportUids()
  {
    return $this->customDataImportUids;
  }
}


class_alias(AnalyticsDataimportDeleteUploadDataRequest::class, 'Google_Service_Analytics_AnalyticsDataimportDeleteUploadDataRequest');
