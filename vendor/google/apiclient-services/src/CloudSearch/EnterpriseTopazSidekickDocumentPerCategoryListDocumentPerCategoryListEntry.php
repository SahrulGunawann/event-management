<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickDocumentPerCategoryListDocumentPerCategoryListEntry extends \Google\Model
{
  public const CATEGORY_UNKNOWN_DOCUMENT = 'UNKNOWN_DOCUMENT';
  
  public const CATEGORY_ACTIONABLE = 'ACTIONABLE';
  public const CATEGORY_VIEWED = 'VIEWED';
  
  public const CATEGORY_REPLIED = 'REPLIED';
  
  public const CATEGORY_MENTION_VIEWED = 'MENTION_VIEWED';
  
  public const CATEGORY_MENTION_REPLIED = 'MENTION_REPLIED';
  
  public const CATEGORY_MENTION_NOT_VIEWED = 'MENTION_NOT_VIEWED';
  
  public const CATEGORY_SHARED_AND_VIEWED = 'SHARED_AND_VIEWED';
  
  public const CATEGORY_SHARED_NOT_VIEWED = 'SHARED_NOT_VIEWED';
  
  public const CATEGORY_EDITED = 'EDITED';
  
  public $category;
  protected $documentType = EnterpriseTopazSidekickCommonDocument::class;
  protected $documentDataType = '';
  
  public $rationale;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setDocument(EnterpriseTopazSidekickCommonDocument $document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setRationale($rationale)
  {
    $this->rationale = $rationale;
  }
  
  public function getRationale()
  {
    return $this->rationale;
  }
}


class_alias(EnterpriseTopazSidekickDocumentPerCategoryListDocumentPerCategoryListEntry::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickDocumentPerCategoryListDocumentPerCategoryListEntry');
