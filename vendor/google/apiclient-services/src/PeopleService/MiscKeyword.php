<?php


namespace Google\Service\PeopleService;

class MiscKeyword extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_OUTLOOK_BILLING_INFORMATION = 'OUTLOOK_BILLING_INFORMATION';
  
  public const TYPE_OUTLOOK_DIRECTORY_SERVER = 'OUTLOOK_DIRECTORY_SERVER';
  
  public const TYPE_OUTLOOK_KEYWORD = 'OUTLOOK_KEYWORD';
  
  public const TYPE_OUTLOOK_MILEAGE = 'OUTLOOK_MILEAGE';
  
  public const TYPE_OUTLOOK_PRIORITY = 'OUTLOOK_PRIORITY';
  
  public const TYPE_OUTLOOK_SENSITIVITY = 'OUTLOOK_SENSITIVITY';
  
  public const TYPE_OUTLOOK_SUBJECT = 'OUTLOOK_SUBJECT';
  
  public const TYPE_OUTLOOK_USER = 'OUTLOOK_USER';
  
  public const TYPE_HOME = 'HOME';
  
  public const TYPE_WORK = 'WORK';
  
  public const TYPE_OTHER = 'OTHER';
  
  public $formattedType;
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $type;
  
  public $value;

  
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


class_alias(MiscKeyword::class, 'Google_Service_PeopleService_MiscKeyword');
