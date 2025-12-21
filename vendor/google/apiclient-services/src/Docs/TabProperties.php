<?php


namespace Google\Service\Docs;

class TabProperties extends \Google\Model
{
  
  public $iconEmoji;
  
  public $index;
  
  public $nestingLevel;
  
  public $parentTabId;
  
  public $tabId;
  
  public $title;

  
  public function setIconEmoji($iconEmoji)
  {
    $this->iconEmoji = $iconEmoji;
  }
  
  public function getIconEmoji()
  {
    return $this->iconEmoji;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setNestingLevel($nestingLevel)
  {
    $this->nestingLevel = $nestingLevel;
  }
  
  public function getNestingLevel()
  {
    return $this->nestingLevel;
  }
  
  public function setParentTabId($parentTabId)
  {
    $this->parentTabId = $parentTabId;
  }
  
  public function getParentTabId()
  {
    return $this->parentTabId;
  }
  
  public function setTabId($tabId)
  {
    $this->tabId = $tabId;
  }
  
  public function getTabId()
  {
    return $this->tabId;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(TabProperties::class, 'Google_Service_Docs_TabProperties');
