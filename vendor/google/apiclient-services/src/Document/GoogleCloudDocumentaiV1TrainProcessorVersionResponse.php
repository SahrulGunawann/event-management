<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1TrainProcessorVersionResponse extends \Google\Model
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


class_alias(GoogleCloudDocumentaiV1TrainProcessorVersionResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1TrainProcessorVersionResponse');
