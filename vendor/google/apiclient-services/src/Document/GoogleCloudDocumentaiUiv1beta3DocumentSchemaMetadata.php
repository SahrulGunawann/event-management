<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3DocumentSchemaMetadata extends \Google\Model
{
  
  public $documentAllowMultipleLabels;
  
  public $documentSplitter;
  
  public $prefixedNamingOnProperties;
  
  public $skipNamingValidation;

  
  public function setDocumentAllowMultipleLabels($documentAllowMultipleLabels)
  {
    $this->documentAllowMultipleLabels = $documentAllowMultipleLabels;
  }
  
  public function getDocumentAllowMultipleLabels()
  {
    return $this->documentAllowMultipleLabels;
  }
  
  public function setDocumentSplitter($documentSplitter)
  {
    $this->documentSplitter = $documentSplitter;
  }
  
  public function getDocumentSplitter()
  {
    return $this->documentSplitter;
  }
  
  public function setPrefixedNamingOnProperties($prefixedNamingOnProperties)
  {
    $this->prefixedNamingOnProperties = $prefixedNamingOnProperties;
  }
  
  public function getPrefixedNamingOnProperties()
  {
    return $this->prefixedNamingOnProperties;
  }
  
  public function setSkipNamingValidation($skipNamingValidation)
  {
    $this->skipNamingValidation = $skipNamingValidation;
  }
  
  public function getSkipNamingValidation()
  {
    return $this->skipNamingValidation;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3DocumentSchemaMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3DocumentSchemaMetadata');
