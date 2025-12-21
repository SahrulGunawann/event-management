<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickDocumentPerCategoryList extends \Google\Collection
{
  public const LIST_TYPE_UNKNOWN_LIST_TYPE = 'UNKNOWN_LIST_TYPE';
  
  public const LIST_TYPE_MENTIONS = 'MENTIONS';
  
  public const LIST_TYPE_SHARES = 'SHARES';
  
  public const LIST_TYPE_NEEDS_ATTENTION = 'NEEDS_ATTENTION';
  
  public const LIST_TYPE_VIEWS = 'VIEWS';
  
  public const LIST_TYPE_EDITS = 'EDITS';
  protected $collection_key = 'documents';
  protected $documentsType = EnterpriseTopazSidekickDocumentPerCategoryListDocumentPerCategoryListEntry::class;
  protected $documentsDataType = 'array';
  
  public $helpMessage;
  
  public $listType;
  
  public $listTypeDescription;
  
  public $responseMessage;

  
  public function setDocuments($documents)
  {
    $this->documents = $documents;
  }
  
  public function getDocuments()
  {
    return $this->documents;
  }
  
  public function setHelpMessage($helpMessage)
  {
    $this->helpMessage = $helpMessage;
  }
  
  public function getHelpMessage()
  {
    return $this->helpMessage;
  }
  
  public function setListType($listType)
  {
    $this->listType = $listType;
  }
  
  public function getListType()
  {
    return $this->listType;
  }
  
  public function setListTypeDescription($listTypeDescription)
  {
    $this->listTypeDescription = $listTypeDescription;
  }
  
  public function getListTypeDescription()
  {
    return $this->listTypeDescription;
  }
  
  public function setResponseMessage($responseMessage)
  {
    $this->responseMessage = $responseMessage;
  }
  
  public function getResponseMessage()
  {
    return $this->responseMessage;
  }
}


class_alias(EnterpriseTopazSidekickDocumentPerCategoryList::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickDocumentPerCategoryList');
