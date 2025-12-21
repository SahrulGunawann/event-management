<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ExportTaxonomiesResponse extends \Google\Collection
{
  protected $collection_key = 'taxonomies';
  protected $taxonomiesType = GoogleCloudDatacatalogV1SerializedTaxonomy::class;
  protected $taxonomiesDataType = 'array';

  
  public function setTaxonomies($taxonomies)
  {
    $this->taxonomies = $taxonomies;
  }
  
  public function getTaxonomies()
  {
    return $this->taxonomies;
  }
}


class_alias(GoogleCloudDatacatalogV1ExportTaxonomiesResponse::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ExportTaxonomiesResponse');
