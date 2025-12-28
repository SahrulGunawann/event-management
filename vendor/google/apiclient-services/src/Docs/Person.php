<?php


namespace Google\Service\Docs;

class Person extends \Google\Collection
{
  protected $collection_key = 'suggestedInsertionIds';
  
  public $personId;
  protected $personPropertiesType = PersonProperties::class;
  protected $personPropertiesDataType = '';
  
  public $suggestedDeletionIds;
  
  public $suggestedInsertionIds;
  protected $suggestedTextStyleChangesType = SuggestedTextStyle::class;
  protected $suggestedTextStyleChangesDataType = 'map';
  protected $textStyleType = TextStyle::class;
  protected $textStyleDataType = '';

  
  public function setPersonId($personId)
  {
    $this->personId = $personId;
  }
  
  public function getPersonId()
  {
    return $this->personId;
  }
  
  public function setPersonProperties(PersonProperties $personProperties)
  {
    $this->personProperties = $personProperties;
  }
  
  public function getPersonProperties()
  {
    return $this->personProperties;
  }
  
  public function setSuggestedDeletionIds($suggestedDeletionIds)
  {
    $this->suggestedDeletionIds = $suggestedDeletionIds;
  }
  
  public function getSuggestedDeletionIds()
  {
    return $this->suggestedDeletionIds;
  }
  
  public function setSuggestedInsertionIds($suggestedInsertionIds)
  {
    $this->suggestedInsertionIds = $suggestedInsertionIds;
  }
  
  public function getSuggestedInsertionIds()
  {
    return $this->suggestedInsertionIds;
  }
  
  public function setSuggestedTextStyleChanges($suggestedTextStyleChanges)
  {
    $this->suggestedTextStyleChanges = $suggestedTextStyleChanges;
  }
  
  public function getSuggestedTextStyleChanges()
  {
    return $this->suggestedTextStyleChanges;
  }
  
  public function setTextStyle(TextStyle $textStyle)
  {
    $this->textStyle = $textStyle;
  }
  
  public function getTextStyle()
  {
    return $this->textStyle;
  }
}


class_alias(Person::class, 'Google_Service_Docs_Person');
