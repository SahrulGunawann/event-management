<?php


namespace Google\Service\PeopleService;

class RelationshipStatus extends \Google\Model
{
  
  public $formattedValue;
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $value;

  
  public function setFormattedValue($formattedValue)
  {
    $this->formattedValue = $formattedValue;
  }
  
  public function getFormattedValue()
  {
    return $this->formattedValue;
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


class_alias(RelationshipStatus::class, 'Google_Service_PeopleService_RelationshipStatus');
