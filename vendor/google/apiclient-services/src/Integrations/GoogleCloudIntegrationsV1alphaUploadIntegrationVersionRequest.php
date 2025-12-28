<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaUploadIntegrationVersionRequest extends \Google\Model
{
  
  public const FILE_FORMAT_FILE_FORMAT_UNSPECIFIED = 'FILE_FORMAT_UNSPECIFIED';
  
  public const FILE_FORMAT_JSON = 'JSON';
  
  public const FILE_FORMAT_YAML = 'YAML';
  
  public $content;
  
  public $fileFormat;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setFileFormat($fileFormat)
  {
    $this->fileFormat = $fileFormat;
  }
  
  public function getFileFormat()
  {
    return $this->fileFormat;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaUploadIntegrationVersionRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaUploadIntegrationVersionRequest');
