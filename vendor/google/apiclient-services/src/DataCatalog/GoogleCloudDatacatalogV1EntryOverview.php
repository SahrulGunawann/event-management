<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1EntryOverview extends \Google\Model
{
  
  public $overview;

  
  public function setOverview($overview)
  {
    $this->overview = $overview;
  }
  
  public function getOverview()
  {
    return $this->overview;
  }
}


class_alias(GoogleCloudDatacatalogV1EntryOverview::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1EntryOverview');
