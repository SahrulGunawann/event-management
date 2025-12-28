<?php


namespace Google\Service\Docs;

class UpdateDocumentStyleRequest extends \Google\Model
{
  protected $documentStyleType = DocumentStyle::class;
  protected $documentStyleDataType = '';
  
  public $fields;
  
  public $tabId;

  
  public function setDocumentStyle(DocumentStyle $documentStyle)
  {
    $this->documentStyle = $documentStyle;
  }
  
  public function getDocumentStyle()
  {
    return $this->documentStyle;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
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


class_alias(UpdateDocumentStyleRequest::class, 'Google_Service_Docs_UpdateDocumentStyleRequest');
