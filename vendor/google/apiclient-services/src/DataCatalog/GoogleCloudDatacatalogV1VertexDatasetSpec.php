<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1VertexDatasetSpec extends \Google\Model
{
  
  public const DATA_TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  
  public const DATA_TYPE_TABLE = 'TABLE';
  
  public const DATA_TYPE_IMAGE = 'IMAGE';
  
  public const DATA_TYPE_TEXT = 'TEXT';
  
  public const DATA_TYPE_VIDEO = 'VIDEO';
  
  public const DATA_TYPE_CONVERSATION = 'CONVERSATION';
  
  public const DATA_TYPE_TIME_SERIES = 'TIME_SERIES';
  
  public const DATA_TYPE_DOCUMENT = 'DOCUMENT';
  
  public const DATA_TYPE_TEXT_TO_SPEECH = 'TEXT_TO_SPEECH';
  
  public const DATA_TYPE_TRANSLATION = 'TRANSLATION';
  
  public const DATA_TYPE_STORE_VISION = 'STORE_VISION';
  
  public const DATA_TYPE_ENTERPRISE_KNOWLEDGE_GRAPH = 'ENTERPRISE_KNOWLEDGE_GRAPH';
  
  public const DATA_TYPE_TEXT_PROMPT = 'TEXT_PROMPT';
  
  public $dataItemCount;
  
  public $dataType;

  
  public function setDataItemCount($dataItemCount)
  {
    $this->dataItemCount = $dataItemCount;
  }
  
  public function getDataItemCount()
  {
    return $this->dataItemCount;
  }
  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
}


class_alias(GoogleCloudDatacatalogV1VertexDatasetSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1VertexDatasetSpec');
