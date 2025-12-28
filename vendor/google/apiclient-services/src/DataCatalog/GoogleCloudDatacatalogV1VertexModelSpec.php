<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1VertexModelSpec extends \Google\Collection
{
  protected $collection_key = 'versionAliases';
  
  public $containerImageUri;
  
  public $versionAliases;
  
  public $versionDescription;
  
  public $versionId;
  protected $vertexModelSourceInfoType = GoogleCloudDatacatalogV1VertexModelSourceInfo::class;
  protected $vertexModelSourceInfoDataType = '';

  
  public function setContainerImageUri($containerImageUri)
  {
    $this->containerImageUri = $containerImageUri;
  }
  
  public function getContainerImageUri()
  {
    return $this->containerImageUri;
  }
  
  public function setVersionAliases($versionAliases)
  {
    $this->versionAliases = $versionAliases;
  }
  
  public function getVersionAliases()
  {
    return $this->versionAliases;
  }
  
  public function setVersionDescription($versionDescription)
  {
    $this->versionDescription = $versionDescription;
  }
  
  public function getVersionDescription()
  {
    return $this->versionDescription;
  }
  
  public function setVersionId($versionId)
  {
    $this->versionId = $versionId;
  }
  
  public function getVersionId()
  {
    return $this->versionId;
  }
  
  public function setVertexModelSourceInfo(GoogleCloudDatacatalogV1VertexModelSourceInfo $vertexModelSourceInfo)
  {
    $this->vertexModelSourceInfo = $vertexModelSourceInfo;
  }
  
  public function getVertexModelSourceInfo()
  {
    return $this->vertexModelSourceInfo;
  }
}


class_alias(GoogleCloudDatacatalogV1VertexModelSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1VertexModelSpec');
