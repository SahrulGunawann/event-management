<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SharePointSources extends \Google\Collection
{
  protected $collection_key = 'sharePointSources';
  protected $sharePointSourcesType = GoogleCloudAiplatformV1SharePointSourcesSharePointSource::class;
  protected $sharePointSourcesDataType = 'array';

  
  public function setSharePointSources($sharePointSources)
  {
    $this->sharePointSources = $sharePointSources;
  }
  
  public function getSharePointSources()
  {
    return $this->sharePointSources;
  }
}


class_alias(GoogleCloudAiplatformV1SharePointSources::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SharePointSources');
