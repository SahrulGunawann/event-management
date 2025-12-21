<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1CrossRegionalSource extends \Google\Model
{
  
  public $taxonomy;

  
  public function setTaxonomy($taxonomy)
  {
    $this->taxonomy = $taxonomy;
  }
  
  public function getTaxonomy()
  {
    return $this->taxonomy;
  }
}


class_alias(GoogleCloudDatacatalogV1CrossRegionalSource::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1CrossRegionalSource');
