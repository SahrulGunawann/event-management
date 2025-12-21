<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3TrainProcessorVersionResponse extends \Google\Model
{
  
  public $processorVersion;

  
  public function setProcessorVersion($processorVersion)
  {
    $this->processorVersion = $processorVersion;
  }
  
  public function getProcessorVersion()
  {
    return $this->processorVersion;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3TrainProcessorVersionResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3TrainProcessorVersionResponse');
