<?php


namespace Google\Service\PeopleService;

class Interest extends \Google\Model
{
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $value;

  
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


class_alias(Interest::class, 'Google_Service_PeopleService_Interest');
