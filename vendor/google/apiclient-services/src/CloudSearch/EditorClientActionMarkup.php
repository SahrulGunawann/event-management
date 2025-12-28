<?php


namespace Google\Service\CloudSearch;

class EditorClientActionMarkup extends \Google\Model
{
  protected $requestFileScopeForActiveDocumentType = RequestFileScopeForActiveDocument::class;
  protected $requestFileScopeForActiveDocumentDataType = '';

  
  public function setRequestFileScopeForActiveDocument(RequestFileScopeForActiveDocument $requestFileScopeForActiveDocument)
  {
    $this->requestFileScopeForActiveDocument = $requestFileScopeForActiveDocument;
  }
  
  public function getRequestFileScopeForActiveDocument()
  {
    return $this->requestFileScopeForActiveDocument;
  }
}


class_alias(EditorClientActionMarkup::class, 'Google_Service_CloudSearch_EditorClientActionMarkup');
