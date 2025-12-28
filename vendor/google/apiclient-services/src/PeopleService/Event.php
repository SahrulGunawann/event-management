<?php


namespace Google\Service\PeopleService;

class Event extends \Google\Model
{
  protected $dateType = Date::class;
  protected $dateDataType = '';
  
  public $formattedType;
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $type;

  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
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
}


class_alias(Event::class, 'Google_Service_PeopleService_Event');
