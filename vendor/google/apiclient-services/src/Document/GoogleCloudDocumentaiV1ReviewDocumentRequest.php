<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ReviewDocumentRequest extends \Google\Model
{
  
  public const PRIORITY_DEFAULT = 'DEFAULT';
  
  public const PRIORITY_URGENT = 'URGENT';
  protected $documentSchemaType = GoogleCloudDocumentaiV1DocumentSchema::class;
  protected $documentSchemaDataType = '';
  
  public $enableSchemaValidation;
  protected $inlineDocumentType = GoogleCloudDocumentaiV1Document::class;
  protected $inlineDocumentDataType = '';
  
  public $priority;

  
  public function setDocumentSchema(GoogleCloudDocumentaiV1DocumentSchema $documentSchema)
  {
    $this->documentSchema = $documentSchema;
  }
  
  public function getDocumentSchema()
  {
    return $this->documentSchema;
  }
  
  public function setEnableSchemaValidation($enableSchemaValidation)
  {
    $this->enableSchemaValidation = $enableSchemaValidation;
  }
  
  public function getEnableSchemaValidation()
  {
    return $this->enableSchemaValidation;
  }
  
  public function setInlineDocument(GoogleCloudDocumentaiV1Document $inlineDocument)
  {
    $this->inlineDocument = $inlineDocument;
  }
  
  public function getInlineDocument()
  {
    return $this->inlineDocument;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
}


class_alias(GoogleCloudDocumentaiV1ReviewDocumentRequest::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ReviewDocumentRequest');
