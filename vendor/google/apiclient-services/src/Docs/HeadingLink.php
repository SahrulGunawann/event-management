<?php


namespace Google\Service\Docs;

class HeadingLink extends \Google\Model
{
  
  public $id;
  
  public $tabId;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setTabId($tabId)
  {
    $this->tabId = $tabId;
  }
  
  public function getTabId()
  {
    return $this->tabId;
  }
}


class_alias(HeadingLink::class, 'Google_Service_Docs_HeadingLink');
