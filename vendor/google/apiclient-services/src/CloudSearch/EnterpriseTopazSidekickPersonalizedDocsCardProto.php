<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickPersonalizedDocsCardProto extends \Google\Collection
{
  protected $collection_key = 'documentGroup';
  protected $documentGroupType = EnterpriseTopazSidekickDocumentGroup::class;
  protected $documentGroupDataType = 'array';

  
  public function setDocumentGroup($documentGroup)
  {
    $this->documentGroup = $documentGroup;
  }
  
  public function getDocumentGroup()
  {
    return $this->documentGroup;
  }
}


class_alias(EnterpriseTopazSidekickPersonalizedDocsCardProto::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickPersonalizedDocsCardProto');
