<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ReplaceTaxonomyRequest extends \Google\Model
{
  protected $serializedTaxonomyType = GoogleCloudDatacatalogV1SerializedTaxonomy::class;
  protected $serializedTaxonomyDataType = '';

  
  public function setSerializedTaxonomy(GoogleCloudDatacatalogV1SerializedTaxonomy $serializedTaxonomy)
  {
    $this->serializedTaxonomy = $serializedTaxonomy;
  }
  
  public function getSerializedTaxonomy()
  {
    return $this->serializedTaxonomy;
  }
}


class_alias(GoogleCloudDatacatalogV1ReplaceTaxonomyRequest::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ReplaceTaxonomyRequest');
