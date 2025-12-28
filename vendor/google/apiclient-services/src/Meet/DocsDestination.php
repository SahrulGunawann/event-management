<?php


namespace Google\Service\Meet;

class DocsDestination extends \Google\Model
{
  
  public $document;
  
  public $exportUri;

  
  public function setDocument($document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setExportUri($exportUri)
  {
    $this->exportUri = $exportUri;
  }
  
  public function getExportUri()
  {
    return $this->exportUri;
  }
}


class_alias(DocsDestination::class, 'Google_Service_Meet_DocsDestination');
