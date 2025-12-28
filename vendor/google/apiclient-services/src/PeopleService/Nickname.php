<?php


namespace Google\Service\PeopleService;

class Nickname extends \Google\Model
{
  
  public const TYPE_DEFAULT = 'DEFAULT';
  
  public const TYPE_MAIDEN_NAME = 'MAIDEN_NAME';
  
  public const TYPE_INITIALS = 'INITIALS';
  
  public const TYPE_GPLUS = 'GPLUS';
  
  public const TYPE_OTHER_NAME = 'OTHER_NAME';
  
  public const TYPE_ALTERNATE_NAME = 'ALTERNATE_NAME';
  
  public const TYPE_SHORT_NAME = 'SHORT_NAME';
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $type;
  
  public $value;

  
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


class_alias(Nickname::class, 'Google_Service_PeopleService_Nickname');
