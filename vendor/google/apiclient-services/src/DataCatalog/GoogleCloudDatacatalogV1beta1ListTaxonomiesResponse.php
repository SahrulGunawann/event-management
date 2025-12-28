<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1ListTaxonomiesResponse extends \Google\Collection
{
  protected $collection_key = 'taxonomies';
  public $nextPageToken;
  protected $taxonomiesType = GoogleCloudDatacatalogV1beta1Taxonomy::class;
  protected $taxonomiesDataType = 'array';

  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTaxonomies($taxonomies)
  {
    $this->taxonomies = $taxonomies;
  }
  
  public function getTaxonomies()
  {
    return $this->taxonomies;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1ListTaxonomiesResponse::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1ListTaxonomiesResponse');
