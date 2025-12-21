<?php


namespace Google\Service\Eventarc;

class EventType extends \Google\Collection
{
  protected $collection_key = 'filteringAttributes';
  
  public $description;
  
  public $eventSchemaUri;
  protected $filteringAttributesType = FilteringAttribute::class;
  protected $filteringAttributesDataType = 'array';
  
  public $type;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEventSchemaUri($eventSchemaUri)
  {
    $this->eventSchemaUri = $eventSchemaUri;
  }
  
  public function getEventSchemaUri()
  {
    return $this->eventSchemaUri;
  }
  
  public function setFilteringAttributes($filteringAttributes)
  {
    $this->filteringAttributes = $filteringAttributes;
  }
  
  public function getFilteringAttributes()
  {
    return $this->filteringAttributes;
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


class_alias(EventType::class, 'Google_Service_Eventarc_EventType');
