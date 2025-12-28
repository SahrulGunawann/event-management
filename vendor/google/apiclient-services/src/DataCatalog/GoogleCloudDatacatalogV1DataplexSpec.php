<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1DataplexSpec extends \Google\Model
{
  
  public $asset;
  
  public $compressionFormat;
  protected $dataFormatType = GoogleCloudDatacatalogV1PhysicalSchema::class;
  protected $dataFormatDataType = '';
  
  public $projectId;

  
  public function setAsset($asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
  
  public function setCompressionFormat($compressionFormat)
  {
    $this->compressionFormat = $compressionFormat;
  }
  
  public function getCompressionFormat()
  {
    return $this->compressionFormat;
  }
  
  public function setDataFormat(GoogleCloudDatacatalogV1PhysicalSchema $dataFormat)
  {
    $this->dataFormat = $dataFormat;
  }
  
  public function getDataFormat()
  {
    return $this->dataFormat;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(GoogleCloudDatacatalogV1DataplexSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1DataplexSpec');
