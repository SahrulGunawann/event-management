<?php


namespace Google\Service\PeopleService;

class Residence extends \Google\Model
{
  
  public $current;
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $value;

  
  public function setCurrent($current)
  {
    $this->current = $current;
  }
  
  public function getCurrent()
  {
    return $this->current;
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


class_alias(Residence::class, 'Google_Service_PeopleService_Residence');
