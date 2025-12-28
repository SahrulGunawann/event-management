<?php


namespace Google\Service\Games;

class EventDefinition extends \Google\Collection
{
  
  public const VISIBILITY_REVEALED = 'REVEALED';
  
  public const VISIBILITY_HIDDEN = 'HIDDEN';
  protected $collection_key = 'childEvents';
  protected $childEventsType = EventChild::class;
  protected $childEventsDataType = 'array';
  
  public $description;
  
  public $displayName;
  
  public $id;
  
  public $imageUrl;
  
  public $isDefaultImageUrl;
  
  public $kind;
  
  public $visibility;

  
  public function setChildEvents($childEvents)
  {
    $this->childEvents = $childEvents;
  }
  
  public function getChildEvents()
  {
    return $this->childEvents;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setImageUrl($imageUrl)
  {
    $this->imageUrl = $imageUrl;
  }
  
  public function getImageUrl()
  {
    return $this->imageUrl;
  }
  
  public function setIsDefaultImageUrl($isDefaultImageUrl)
  {
    $this->isDefaultImageUrl = $isDefaultImageUrl;
  }
  
  public function getIsDefaultImageUrl()
  {
    return $this->isDefaultImageUrl;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setVisibility($visibility)
  {
    $this->visibility = $visibility;
  }
  
  public function getVisibility()
  {
    return $this->visibility;
  }
}


class_alias(EventDefinition::class, 'Google_Service_Games_EventDefinition');
