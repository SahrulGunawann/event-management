<?php


namespace Google\Service\Docs;

class PositionedObject extends \Google\Collection
{
  protected $collection_key = 'suggestedDeletionIds';
  
  public $objectId;
  protected $positionedObjectPropertiesType = PositionedObjectProperties::class;
  protected $positionedObjectPropertiesDataType = '';
  
  public $suggestedDeletionIds;
  
  public $suggestedInsertionId;
  protected $suggestedPositionedObjectPropertiesChangesType = SuggestedPositionedObjectProperties::class;
  protected $suggestedPositionedObjectPropertiesChangesDataType = 'map';

  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setPositionedObjectProperties(PositionedObjectProperties $positionedObjectProperties)
  {
    $this->positionedObjectProperties = $positionedObjectProperties;
  }
  
  public function getPositionedObjectProperties()
  {
    return $this->positionedObjectProperties;
  }
  
  public function setSuggestedDeletionIds($suggestedDeletionIds)
  {
    $this->suggestedDeletionIds = $suggestedDeletionIds;
  }
  
  public function getSuggestedDeletionIds()
  {
    return $this->suggestedDeletionIds;
  }
  
  public function setSuggestedInsertionId($suggestedInsertionId)
  {
    $this->suggestedInsertionId = $suggestedInsertionId;
  }
  
  public function getSuggestedInsertionId()
  {
    return $this->suggestedInsertionId;
  }
  
  public function setSuggestedPositionedObjectPropertiesChanges($suggestedPositionedObjectPropertiesChanges)
  {
    $this->suggestedPositionedObjectPropertiesChanges = $suggestedPositionedObjectPropertiesChanges;
  }
  
  public function getSuggestedPositionedObjectPropertiesChanges()
  {
    return $this->suggestedPositionedObjectPropertiesChanges;
  }
}


class_alias(PositionedObject::class, 'Google_Service_Docs_PositionedObject');
