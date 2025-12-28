<?php


namespace Google\Service\PeopleService;

class Biography extends \Google\Model
{
  
  public const CONTENT_TYPE_CONTENT_TYPE_UNSPECIFIED = 'CONTENT_TYPE_UNSPECIFIED';
  
  public const CONTENT_TYPE_TEXT_PLAIN = 'TEXT_PLAIN';
  
  public const CONTENT_TYPE_TEXT_HTML = 'TEXT_HTML';
  
  public $contentType;
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $value;

  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setMetadata(FieldMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Biography::class, 'Google_Service_PeopleService_Biography');
