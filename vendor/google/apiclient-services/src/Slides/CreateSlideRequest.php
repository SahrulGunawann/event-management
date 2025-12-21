<?php


namespace Google\Service\Slides;

class CreateSlideRequest extends \Google\Collection
{
  protected $collection_key = 'placeholderIdMappings';
  
  public $insertionIndex;
  
  public $objectId;
  protected $placeholderIdMappingsType = LayoutPlaceholderIdMapping::class;
  protected $placeholderIdMappingsDataType = 'array';
  protected $slideLayoutReferenceType = LayoutReference::class;
  protected $slideLayoutReferenceDataType = '';

  
  public function setInsertionIndex($insertionIndex)
  {
    $this->insertionIndex = $insertionIndex;
  }
  
  public function getInsertionIndex()
  {
    return $this->insertionIndex;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setPlaceholderIdMappings($placeholderIdMappings)
  {
    $this->placeholderIdMappings = $placeholderIdMappings;
  }
  
  public function getPlaceholderIdMappings()
  {
    return $this->placeholderIdMappings;
  }
  
  public function setSlideLayoutReference(LayoutReference $slideLayoutReference)
  {
    $this->slideLayoutReference = $slideLayoutReference;
  }
  
  public function getSlideLayoutReference()
  {
    return $this->slideLayoutReference;
  }
}


class_alias(CreateSlideRequest::class, 'Google_Service_Slides_CreateSlideRequest');
