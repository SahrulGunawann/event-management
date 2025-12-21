<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1CommonUsageStats extends \Google\Model
{
  
  public $viewCount;

  
  public function setViewCount($viewCount)
  {
    $this->viewCount = $viewCount;
  }
  
  public function getViewCount()
  {
    return $this->viewCount;
  }
}


class_alias(GoogleCloudDatacatalogV1CommonUsageStats::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1CommonUsageStats');
