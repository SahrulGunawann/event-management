<?php


namespace Google\Service\Docs;

class ReplaceAllTextRequest extends \Google\Model
{
  protected $containsTextType = SubstringMatchCriteria::class;
  protected $containsTextDataType = '';
  
  public $replaceText;
  protected $tabsCriteriaType = TabsCriteria::class;
  protected $tabsCriteriaDataType = '';

  
  public function setContainsText(SubstringMatchCriteria $containsText)
  {
    $this->containsText = $containsText;
  }
  
  public function getContainsText()
  {
    return $this->containsText;
  }
  
  public function setReplaceText($replaceText)
  {
    $this->replaceText = $replaceText;
  }
  
  public function getReplaceText()
  {
    return $this->replaceText;
  }
  
  public function setTabsCriteria(TabsCriteria $tabsCriteria)
  {
    $this->tabsCriteria = $tabsCriteria;
  }
  
  public function getTabsCriteria()
  {
    return $this->tabsCriteria;
  }
}


class_alias(ReplaceAllTextRequest::class, 'Google_Service_Docs_ReplaceAllTextRequest');
