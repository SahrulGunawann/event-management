<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1GenerateSchemaVersionRequestGenerateSchemaVersionParams extends \Google\Model
{
  protected $historyType = GoogleCloudDocumentaiV1SchemaGenerationHistory::class;
  protected $historyDataType = '';
  
  public $prompt;

  
  public function setHistory(GoogleCloudDocumentaiV1SchemaGenerationHistory $history)
  {
    $this->history = $history;
  }
  
  public function getHistory()
  {
    return $this->history;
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


class_alias(GoogleCloudDocumentaiV1GenerateSchemaVersionRequestGenerateSchemaVersionParams::class, 'Google_Service_Document_GoogleCloudDocumentaiV1GenerateSchemaVersionRequestGenerateSchemaVersionParams');
