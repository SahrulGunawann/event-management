<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1DatasetSpec extends \Google\Model
{
  protected $vertexDatasetSpecType = GoogleCloudDatacatalogV1VertexDatasetSpec::class;
  protected $vertexDatasetSpecDataType = '';

  
  public function setVertexDatasetSpec(GoogleCloudDatacatalogV1VertexDatasetSpec $vertexDatasetSpec)
  {
    $this->vertexDatasetSpec = $vertexDatasetSpec;
  }
  
  public function getVertexDatasetSpec()
  {
    return $this->vertexDatasetSpec;
  }
}


class_alias(GoogleCloudDatacatalogV1DatasetSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1DatasetSpec');
