<?php


namespace Google\Service\Docs;

class DocumentFormat extends \Google\Model
{
  
  public const DOCUMENT_MODE_DOCUMENT_MODE_UNSPECIFIED = 'DOCUMENT_MODE_UNSPECIFIED';
  
  public const DOCUMENT_MODE_PAGES = 'PAGES';
  
  public const DOCUMENT_MODE_PAGELESS = 'PAGELESS';
  
  public $documentMode;

  
  public function setDocumentMode($documentMode)
  {
    $this->documentMode = $documentMode;
  }
  
  public function getDocumentMode()
  {
    return $this->documentMode;
  }
}


class_alias(DocumentFormat::class, 'Google_Service_Docs_DocumentFormat');
