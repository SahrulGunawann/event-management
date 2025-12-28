<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1SetDefaultProcessorVersionRequest extends \Google\Model
{
  
  public $defaultProcessorVersion;

  
  public function setDefaultProcessorVersion($defaultProcessorVersion)
  {
    $this->defaultProcessorVersion = $defaultProcessorVersion;
  }
  
  public function getDefaultProcessorVersion()
  {
    return $this->defaultProcessorVersion;
  }
}


class_alias(GoogleCloudDocumentaiV1SetDefaultProcessorVersionRequest::class, 'Google_Service_Document_GoogleCloudDocumentaiV1SetDefaultProcessorVersionRequest');
