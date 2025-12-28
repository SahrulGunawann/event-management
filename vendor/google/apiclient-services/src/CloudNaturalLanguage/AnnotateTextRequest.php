<?php


namespace Google\Service\CloudNaturalLanguage;

class AnnotateTextRequest extends \Google\Model
{
  
  public const ENCODING_TYPE_NONE = 'NONE';
  
  public const ENCODING_TYPE_UTF8 = 'UTF8';
  
  public const ENCODING_TYPE_UTF16 = 'UTF16';
  
  public const ENCODING_TYPE_UTF32 = 'UTF32';
  protected $documentType = Document::class;
  protected $documentDataType = '';
  
  public $encodingType;
  protected $featuresType = AnnotateTextRequestFeatures::class;
  protected $featuresDataType = '';

  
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
  
  public function setFeatures(AnnotateTextRequestFeatures $features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
}


class_alias(AnnotateTextRequest::class, 'Google_Service_CloudNaturalLanguage_AnnotateTextRequest');
