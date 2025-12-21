<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1ImportTaxonomiesResponse extends \Google\Collection
{
  protected $collection_key = 'taxonomies';
  protected $taxonomiesType = GoogleCloudDatacatalogV1beta1Taxonomy::class;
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


class_alias(GoogleCloudDatacatalogV1beta1ImportTaxonomiesResponse::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1ImportTaxonomiesResponse');
