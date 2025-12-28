<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ExportProcessorVersionResponse extends \Google\Model
{
  
  public $gcsUri;

  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3ExportProcessorVersionResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ExportProcessorVersionResponse');
