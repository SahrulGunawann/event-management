<?php


namespace Google\Service\Docs;

class DeleteFooterRequest extends \Google\Model
{
  
  public $footerId;
  
  public $tabId;

  
  public function setFooterId($footerId)
  {
    $this->footerId = $footerId;
  }
  
  public function getFooterId()
  {
    return $this->footerId;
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


class_alias(DeleteFooterRequest::class, 'Google_Service_Docs_DeleteFooterRequest');
