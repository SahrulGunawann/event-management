<?php


namespace Google\Service\Docs;

class DocsList extends \Google\Collection
{
  protected $collection_key = 'suggestedDeletionIds';
  protected $listPropertiesType = ListProperties::class;
  protected $listPropertiesDataType = '';
  
  public $suggestedDeletionIds;
  
  public $suggestedInsertionId;
  protected $suggestedListPropertiesChangesType = SuggestedListProperties::class;
  protected $suggestedListPropertiesChangesDataType = 'map';

  
  public function setListProperties(ListProperties $listProperties)
  {
    $this->listProperties = $listProperties;
  }
  
  public function getListProperties()
  {
    return $this->listProperties;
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
  
  public function setSuggestedListPropertiesChanges($suggestedListPropertiesChanges)
  {
    $this->suggestedListPropertiesChanges = $suggestedListPropertiesChanges;
  }
  
  public function getSuggestedListPropertiesChanges()
  {
    return $this->suggestedListPropertiesChanges;
  }
}


class_alias(DocsList::class, 'Google_Service_Docs_DocsList');
