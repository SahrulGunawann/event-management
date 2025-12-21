<?php


namespace Google\Service\PeopleService;

class UserDefined extends \Google\Model
{
  
  public $key;
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $value;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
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


class_alias(UserDefined::class, 'Google_Service_PeopleService_UserDefined');
