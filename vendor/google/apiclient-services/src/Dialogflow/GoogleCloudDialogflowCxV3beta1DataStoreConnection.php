<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1DataStoreConnection extends \Google\Model
{
  
  public const DATA_STORE_TYPE_DATA_STORE_TYPE_UNSPECIFIED = 'DATA_STORE_TYPE_UNSPECIFIED';
  
  public const DATA_STORE_TYPE_PUBLIC_WEB = 'PUBLIC_WEB';
  
  public const DATA_STORE_TYPE_UNSTRUCTURED = 'UNSTRUCTURED';
  
  public const DATA_STORE_TYPE_STRUCTURED = 'STRUCTURED';
  
  public const DOCUMENT_PROCESSING_MODE_DOCUMENT_PROCESSING_MODE_UNSPECIFIED = 'DOCUMENT_PROCESSING_MODE_UNSPECIFIED';
  
  public const DOCUMENT_PROCESSING_MODE_DOCUMENTS = 'DOCUMENTS';
  
  public const DOCUMENT_PROCESSING_MODE_CHUNKS = 'CHUNKS';
  
  public $dataStore;
  
  public $dataStoreType;
  
  public $documentProcessingMode;

  
  public function setDataStore($dataStore)
  {
    $this->dataStore = $dataStore;
  }
  
  public function getDataStore()
  {
    return $this->dataStore;
  }
  
  public function setDataStoreType($dataStoreType)
  {
    $this->dataStoreType = $dataStoreType;
  }
  
  public function getDataStoreType()
  {
    return $this->dataStoreType;
  }
  
  public function setDocumentProcessingMode($documentProcessingMode)
  {
    $this->documentProcessingMode = $documentProcessingMode;
  }
  
  public function getDocumentProcessingMode()
  {
    return $this->documentProcessingMode;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1DataStoreConnection::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1DataStoreConnection');
