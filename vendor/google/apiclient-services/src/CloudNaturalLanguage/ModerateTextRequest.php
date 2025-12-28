<?php


namespace Google\Service\CloudNaturalLanguage;

class ModerateTextRequest extends \Google\Model
{
  
  public const MODEL_VERSION_MODEL_VERSION_UNSPECIFIED = 'MODEL_VERSION_UNSPECIFIED';
  
  public const MODEL_VERSION_MODEL_VERSION_1 = 'MODEL_VERSION_1';
  
  public const MODEL_VERSION_MODEL_VERSION_2 = 'MODEL_VERSION_2';
  protected $documentType = Document::class;
  protected $documentDataType = '';
  
  public $modelVersion;

  
  public function setDocument(Document $document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setModelVersion($modelVersion)
  {
    $this->modelVersion = $modelVersion;
  }
  
  public function getModelVersion()
  {
    return $this->modelVersion;
  }
}


class_alias(ModerateTextRequest::class, 'Google_Service_CloudNaturalLanguage_ModerateTextRequest');
