<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickRecentDocumentsCardProto extends \Google\Collection
{
  protected $collection_key = 'document';
  protected $documentType = EnterpriseTopazSidekickCommonDocument::class;
  protected $documentDataType = 'array';

  
  public function setDocument($document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
}


class_alias(EnterpriseTopazSidekickRecentDocumentsCardProto::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickRecentDocumentsCardProto');
