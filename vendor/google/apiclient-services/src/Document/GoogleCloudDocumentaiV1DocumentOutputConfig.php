<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1DocumentOutputConfig extends \Google\Model
{
  protected $gcsOutputConfigType = GoogleCloudDocumentaiV1DocumentOutputConfigGcsOutputConfig::class;
  protected $gcsOutputConfigDataType = '';

  
  public function setGcsOutputConfig(GoogleCloudDocumentaiV1DocumentOutputConfigGcsOutputConfig $gcsOutputConfig)
  {
    $this->gcsOutputConfig = $gcsOutputConfig;
  }
  
  public function getGcsOutputConfig()
  {
    return $this->gcsOutputConfig;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentOutputConfig::class, 'Google_Service_Document_GoogleCloudDocumentaiV1DocumentOutputConfig');
