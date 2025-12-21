<?php


namespace Google\Service\CloudNaturalLanguage;

class ClassifyTextRequest extends \Google\Model
{
  protected $documentType = Document::class;
  protected $documentDataType = '';

  
  public function setDocument(Document $document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
}


class_alias(ClassifyTextRequest::class, 'Google_Service_CloudNaturalLanguage_ClassifyTextRequest');
