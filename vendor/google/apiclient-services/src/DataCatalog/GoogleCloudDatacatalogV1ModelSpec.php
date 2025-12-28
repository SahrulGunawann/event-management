<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ModelSpec extends \Google\Model
{
  protected $vertexModelSpecType = GoogleCloudDatacatalogV1VertexModelSpec::class;
  protected $vertexModelSpecDataType = '';

  
  public function setVertexModelSpec(GoogleCloudDatacatalogV1VertexModelSpec $vertexModelSpec)
  {
    $this->vertexModelSpec = $vertexModelSpec;
  }
  
  public function getVertexModelSpec()
  {
    return $this->vertexModelSpec;
  }
}


class_alias(GoogleCloudDatacatalogV1ModelSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ModelSpec');
