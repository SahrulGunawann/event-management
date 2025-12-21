<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaDownloadJsonPackageResponse extends \Google\Collection
{
  protected $collection_key = 'files';
  protected $filesType = GoogleCloudIntegrationsV1alphaFile::class;
  protected $filesDataType = 'array';

  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaDownloadJsonPackageResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaDownloadJsonPackageResponse');
