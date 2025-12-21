<?php


namespace Google\Service\CloudNaturalLanguage;

class AnalyzeEntitySentimentRequest extends \Google\Model
{
  protected $documentType = Document::class;
  protected $documentDataType = '';
  
  public $encodingType;

  
  public function setDocument(Document $document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setEncodingType($encodingType)
  {
    $this->encodingType = $encodingType;
  }
  
  public function getEncodingType()
  {
    return $this->encodingType;
  }
}


class_alias(AnalyzeEntitySentimentRequest::class, 'Google_Service_CloudNaturalLanguage_AnalyzeEntitySentimentRequest');
