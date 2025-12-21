<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1SchemaGenerationIteration extends \Google\Model
{
  protected $adjustedSchemaType = GoogleCloudDocumentaiV1SchemaVersion::class;
  protected $adjustedSchemaDataType = '';
  protected $generatedSchemaType = GoogleCloudDocumentaiV1SchemaVersion::class;
  protected $generatedSchemaDataType = '';
  
  public $prompt;

  
  public function setAdjustedSchema(GoogleCloudDocumentaiV1SchemaVersion $adjustedSchema)
  {
    $this->adjustedSchema = $adjustedSchema;
  }
  
  public function getAdjustedSchema()
  {
    return $this->adjustedSchema;
  }
  
  public function setGeneratedSchema(GoogleCloudDocumentaiV1SchemaVersion $generatedSchema)
  {
    $this->generatedSchema = $generatedSchema;
  }
  
  public function getGeneratedSchema()
  {
    return $this->generatedSchema;
  }
  
  public function setPrompt($prompt)
  {
    $this->prompt = $prompt;
  }
  
  public function getPrompt()
  {
    return $this->prompt;
  }
}


class_alias(GoogleCloudDocumentaiV1SchemaGenerationIteration::class, 'Google_Service_Document_GoogleCloudDocumentaiV1SchemaGenerationIteration');
