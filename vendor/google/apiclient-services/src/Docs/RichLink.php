<?php


namespace Google\Service\Docs;

class RichLink extends \Google\Collection
{
  protected $collection_key = 'suggestedInsertionIds';
  
  public $richLinkId;
  protected $richLinkPropertiesType = RichLinkProperties::class;
  protected $richLinkPropertiesDataType = '';
  
  public $suggestedDeletionIds;
  
  public $suggestedInsertionIds;
  protected $suggestedTextStyleChangesType = SuggestedTextStyle::class;
  protected $suggestedTextStyleChangesDataType = 'map';
  protected $textStyleType = TextStyle::class;
  protected $textStyleDataType = '';

  
  public function setRichLinkId($richLinkId)
  {
    $this->richLinkId = $richLinkId;
  }
  
  public function getRichLinkId()
  {
    return $this->richLinkId;
  }
  
  public function setRichLinkProperties(RichLinkProperties $richLinkProperties)
  {
    $this->richLinkProperties = $richLinkProperties;
  }
  
  public function getRichLinkProperties()
  {
    return $this->richLinkProperties;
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


class_alias(RichLink::class, 'Google_Service_Docs_RichLink');
