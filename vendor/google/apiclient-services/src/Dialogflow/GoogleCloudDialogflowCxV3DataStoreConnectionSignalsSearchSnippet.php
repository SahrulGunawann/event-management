<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3DataStoreConnectionSignalsSearchSnippet extends \Google\Model
{
  
  public $documentTitle;
  
  public $documentUri;
  
  public $metadata;
  
  public $text;

  
  public function setDocumentTitle($documentTitle)
  {
    $this->documentTitle = $documentTitle;
  }
  
  public function getDocumentTitle()
  {
    return $this->documentTitle;
  }
  
  public function setDocumentUri($documentUri)
  {
    $this->documentUri = $documentUri;
  }
  
  public function getDocumentUri()
  {
    return $this->documentUri;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDialogflowCxV3DataStoreConnectionSignalsSearchSnippet::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3DataStoreConnectionSignalsSearchSnippet');
