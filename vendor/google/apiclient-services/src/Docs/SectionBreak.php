<?php


namespace Google\Service\Docs;

class SectionBreak extends \Google\Collection
{
  protected $collection_key = 'suggestedInsertionIds';
  protected $sectionStyleType = SectionStyle::class;
  protected $sectionStyleDataType = '';
  
  public $suggestedDeletionIds;
  
  public $suggestedInsertionIds;

  
  public function setSectionStyle(SectionStyle $sectionStyle)
  {
    $this->sectionStyle = $sectionStyle;
  }
  
  public function getSectionStyle()
  {
    return $this->sectionStyle;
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
}


class_alias(SectionBreak::class, 'Google_Service_Docs_SectionBreak');
