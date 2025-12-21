<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ModifyEntryOverviewRequest extends \Google\Model
{
  protected $entryOverviewType = GoogleCloudDatacatalogV1EntryOverview::class;
  protected $entryOverviewDataType = '';

  
  public function setEntryOverview(GoogleCloudDatacatalogV1EntryOverview $entryOverview)
  {
    $this->entryOverview = $entryOverview;
  }
  
  public function getEntryOverview()
  {
    return $this->entryOverview;
  }
}


class_alias(GoogleCloudDatacatalogV1ModifyEntryOverviewRequest::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ModifyEntryOverviewRequest');
