<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaDownloadIntegrationVersionResponse extends \Google\Collection
{
  protected $collection_key = 'files';
  
  public $content;
  protected $filesType = GoogleCloudIntegrationsV1alphaSerializedFile::class;
  protected $filesDataType = 'array';

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaDownloadIntegrationVersionResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaDownloadIntegrationVersionResponse');
