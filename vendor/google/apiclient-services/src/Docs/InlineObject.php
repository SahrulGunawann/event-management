<?php


namespace Google\Service\Docs;

class InlineObject extends \Google\Collection
{
  protected $collection_key = 'suggestedDeletionIds';
  protected $inlineObjectPropertiesType = InlineObjectProperties::class;
  protected $inlineObjectPropertiesDataType = '';
  
  public $objectId;
  
  public $suggestedDeletionIds;
  protected $suggestedInlineObjectPropertiesChangesType = SuggestedInlineObjectProperties::class;
  protected $suggestedInlineObjectPropertiesChangesDataType = 'map';
  
  public $suggestedInsertionId;

  
  public function setInlineObjectProperties(InlineObjectProperties $inlineObjectProperties)
  {
    $this->inlineObjectProperties = $inlineObjectProperties;
  }
  
  public function getInlineObjectProperties()
  {
    return $this->inlineObjectProperties;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setSuggestedDeletionIds($suggestedDeletionIds)
  {
    $this->suggestedDeletionIds = $suggestedDeletionIds;
  }
  
  public function getSuggestedDeletionIds()
  {
    return $this->suggestedDeletionIds;
  }
  
  public function setSuggestedInlineObjectPropertiesChanges($suggestedInlineObjectPropertiesChanges)
  {
    $this->suggestedInlineObjectPropertiesChanges = $suggestedInlineObjectPropertiesChanges;
  }
  
  public function getSuggestedInlineObjectPropertiesChanges()
  {
    return $this->suggestedInlineObjectPropertiesChanges;
  }
  
  public function setSuggestedInsertionId($suggestedInsertionId)
  {
    $this->suggestedInsertionId = $suggestedInsertionId;
  }
  
  public function getSuggestedInsertionId()
  {
    return $this->suggestedInsertionId;
  }
}


class_alias(InlineObject::class, 'Google_Service_Docs_InlineObject');
