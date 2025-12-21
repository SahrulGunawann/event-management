<?php


namespace Google\Service\PeopleService;

class PhoneNumber extends \Google\Model
{
  
  public $canonicalForm;
  
  public $formattedType;
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $type;
  
  public $value;

  
  public function setCanonicalForm($canonicalForm)
  {
    $this->canonicalForm = $canonicalForm;
  }
  
  public function getCanonicalForm()
  {
    return $this->canonicalForm;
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


class_alias(PhoneNumber::class, 'Google_Service_PeopleService_PhoneNumber');
