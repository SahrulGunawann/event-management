<?php


namespace Google\Service\Docs;

class FootnoteReference extends \Google\Collection
{
  protected $collection_key = 'suggestedInsertionIds';
  
  public $footnoteId;
  
  public $footnoteNumber;
  
  public $suggestedDeletionIds;
  
  public $suggestedInsertionIds;
  protected $suggestedTextStyleChangesType = SuggestedTextStyle::class;
  protected $suggestedTextStyleChangesDataType = 'map';
  protected $textStyleType = TextStyle::class;
  protected $textStyleDataType = '';

  
  public function setFootnoteId($footnoteId)
  {
    $this->footnoteId = $footnoteId;
  }
  
  public function getFootnoteId()
  {
    return $this->footnoteId;
  }
  
  public function setFootnoteNumber($footnoteNumber)
  {
    $this->footnoteNumber = $footnoteNumber;
  }
  
  public function getFootnoteNumber()
  {
    return $this->footnoteNumber;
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


class_alias(FootnoteReference::class, 'Google_Service_Docs_FootnoteReference');
