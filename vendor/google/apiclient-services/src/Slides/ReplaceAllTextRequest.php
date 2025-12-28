<?php


namespace Google\Service\Slides;

class ReplaceAllTextRequest extends \Google\Collection
{
  protected $collection_key = 'pageObjectIds';
  protected $containsTextType = SubstringMatchCriteria::class;
  protected $containsTextDataType = '';
  
  public $pageObjectIds;
  
  public $replaceText;

  
  public function setContainsText(SubstringMatchCriteria $containsText)
  {
    $this->containsText = $containsText;
  }
  
  public function getContainsText()
  {
    return $this->containsText;
  }
  
  public function setPageObjectIds($pageObjectIds)
  {
    $this->pageObjectIds = $pageObjectIds;
  }
  
  public function getPageObjectIds()
  {
    return $this->pageObjectIds;
  }
  
  public function setReplaceText($replaceText)
  {
    $this->replaceText = $replaceText;
  }
  
  public function getReplaceText()
  {
    return $this->replaceText;
  }
}


class_alias(ReplaceAllTextRequest::class, 'Google_Service_Slides_ReplaceAllTextRequest');
