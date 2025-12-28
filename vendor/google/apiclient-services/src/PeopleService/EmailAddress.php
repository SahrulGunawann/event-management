<?php


namespace Google\Service\PeopleService;

class EmailAddress extends \Google\Model
{
  
  public $displayName;
  
  public $formattedType;
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $type;
  
  public $value;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFormattedType($formattedType)
  {
    $this->formattedType = $formattedType;
  }
  
  public function getFormattedType()
  {
    return $this->formattedType;
  }
  
  public function setMetadata(FieldMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(EmailAddress::class, 'Google_Service_PeopleService_EmailAddress');
