<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1GenerateSchemaVersionRequest extends \Google\Model
{
  
  public $baseSchemaVersion;
  protected $gcsDocumentsType = GoogleCloudDocumentaiV1GcsDocuments::class;
  protected $gcsDocumentsDataType = '';
  protected $gcsPrefixType = GoogleCloudDocumentaiV1GcsPrefix::class;
  protected $gcsPrefixDataType = '';
  protected $generateSchemaVersionParamsType = GoogleCloudDocumentaiV1GenerateSchemaVersionRequestGenerateSchemaVersionParams::class;
  protected $generateSchemaVersionParamsDataType = '';
  protected $inlineDocumentsType = GoogleCloudDocumentaiV1Documents::class;
  protected $inlineDocumentsDataType = '';
  protected $rawDocumentsType = GoogleCloudDocumentaiV1RawDocuments::class;
  protected $rawDocumentsDataType = '';

  
  public function setBaseSchemaVersion($baseSchemaVersion)
  {
    $this->baseSchemaVersion = $baseSchemaVersion;
  }
  
  public function getBaseSchemaVersion()
  {
    return $this->baseSchemaVersion;
  }
  
  public function setGcsDocuments(GoogleCloudDocumentaiV1GcsDocuments $gcsDocuments)
  {
    $this->gcsDocuments = $gcsDocuments;
  }
  
  public function getGcsDocuments()
  {
    return $this->gcsDocuments;
  }
  
  public function setGcsPrefix(GoogleCloudDocumentaiV1GcsPrefix $gcsPrefix)
  {
    $this->gcsPrefix = $gcsPrefix;
  }
  
  public function getGcsPrefix()
  {
    return $this->gcsPrefix;
  }
  
  public function setGenerateSchemaVersionParams(GoogleCloudDocumentaiV1GenerateSchemaVersionRequestGenerateSchemaVersionParams $generateSchemaVersionParams)
  {
    $this->generateSchemaVersionParams = $generateSchemaVersionParams;
  }
  
  public function getGenerateSchemaVersionParams()
  {
    return $this->generateSchemaVersionParams;
  }
  
  public function setInlineDocuments(GoogleCloudDocumentaiV1Documents $inlineDocuments)
  {
    $this->inlineDocuments = $inlineDocuments;
  }
  
  public function getInlineDocuments()
  {
    return $this->inlineDocuments;
  }
  
  public function setRawDocuments(GoogleCloudDocumentaiV1RawDocuments $rawDocuments)
  {
    $this->rawDocuments = $rawDocuments;
  }
  
  public function getRawDocuments()
  {
    return $this->rawDocuments;
  }
}


class_alias(GoogleCloudDocumentaiV1GenerateSchemaVersionRequest::class, 'Google_Service_Document_GoogleCloudDocumentaiV1GenerateSchemaVersionRequest');
