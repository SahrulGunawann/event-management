<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3RevisionReference extends \Google\Model
{
  
  public $latestProcessorVersion;
  
  public $revisionCase;
  
  public $revisionId;

  
  public function setLatestProcessorVersion($latestProcessorVersion)
  {
    $this->latestProcessorVersion = $latestProcessorVersion;
  }
  
  public function getLatestProcessorVersion()
  {
    return $this->latestProcessorVersion;
  }
  
  public function setRevisionCase($revisionCase)
  {
    $this->revisionCase = $revisionCase;
  }
  
  public function getRevisionCase()
  {
    return $this->revisionCase;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3RevisionReference::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3RevisionReference');
