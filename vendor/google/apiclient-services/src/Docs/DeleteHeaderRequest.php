<?php


namespace Google\Service\Docs;

class DeleteHeaderRequest extends \Google\Model
{
  
  public $headerId;
  
  public $tabId;

  
  public function setHeaderId($headerId)
  {
    $this->headerId = $headerId;
  }
  
  public function getHeaderId()
  {
    return $this->headerId;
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


class_alias(DeleteHeaderRequest::class, 'Google_Service_Docs_DeleteHeaderRequest');
