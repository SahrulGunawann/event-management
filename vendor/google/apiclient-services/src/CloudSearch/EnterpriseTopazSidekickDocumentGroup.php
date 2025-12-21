<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickDocumentGroup extends \Google\Collection
{
  
  public const GROUP_TYPE_UNKNOWN_TYPE = 'UNKNOWN_TYPE';
  
  public const GROUP_TYPE_ALL = 'ALL';
  protected $collection_key = 'personalizedDocument';
  
  public $groupType;
  protected $personalizedDocumentType = EnterpriseTopazSidekickCommonDocument::class;
  protected $personalizedDocumentDataType = 'array';

  
  public function setGroupType($groupType)
  {
    $this->groupType = $groupType;
  }
  
  public function getGroupType()
  {
    return $this->groupType;
  }
  
  public function setPersonalizedDocument($personalizedDocument)
  {
    $this->personalizedDocument = $personalizedDocument;
  }
  
  public function getPersonalizedDocument()
  {
    return $this->personalizedDocument;
  }
}


class_alias(EnterpriseTopazSidekickDocumentGroup::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickDocumentGroup');
