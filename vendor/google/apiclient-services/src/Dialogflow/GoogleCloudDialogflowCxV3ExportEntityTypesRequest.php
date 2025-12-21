<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ExportEntityTypesRequest extends \Google\Collection
{
  
  public const DATA_FORMAT_DATA_FORMAT_UNSPECIFIED = 'DATA_FORMAT_UNSPECIFIED';
  
  public const DATA_FORMAT_BLOB = 'BLOB';
  
  public const DATA_FORMAT_JSON_PACKAGE = 'JSON_PACKAGE';
  protected $collection_key = 'entityTypes';
  
  public $dataFormat;
  
  public $entityTypes;
  
  public $entityTypesContentInline;
  
  public $entityTypesUri;
  
  public $languageCode;

  
  public function setDataFormat($dataFormat)
  {
    $this->dataFormat = $dataFormat;
  }
  
  public function getDataFormat()
  {
    return $this->dataFormat;
  }
  
  public function setEntityTypes($entityTypes)
  {
    $this->entityTypes = $entityTypes;
  }
  
  public function getEntityTypes()
  {
    return $this->entityTypes;
  }
  
  public function setEntityTypesContentInline($entityTypesContentInline)
  {
    $this->entityTypesContentInline = $entityTypesContentInline;
  }
  
  public function getEntityTypesContentInline()
  {
    return $this->entityTypesContentInline;
  }
  
  public function setEntityTypesUri($entityTypesUri)
  {
    $this->entityTypesUri = $entityTypesUri;
  }
  
  public function getEntityTypesUri()
  {
    return $this->entityTypesUri;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
}


class_alias(GoogleCloudDialogflowCxV3ExportEntityTypesRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ExportEntityTypesRequest');
