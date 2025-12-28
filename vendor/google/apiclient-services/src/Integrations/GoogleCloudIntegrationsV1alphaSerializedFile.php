<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaSerializedFile extends \Google\Model
{
  
  public const FILE_INTEGRATION_FILE_UNSPECIFIED = 'INTEGRATION_FILE_UNSPECIFIED';
  
  public const FILE_INTEGRATION = 'INTEGRATION';
  
  public const FILE_INTEGRATION_CONFIG_VARIABLES = 'INTEGRATION_CONFIG_VARIABLES';
  
  public $content;
  
  public $file;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setFile($file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaSerializedFile::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaSerializedFile');
