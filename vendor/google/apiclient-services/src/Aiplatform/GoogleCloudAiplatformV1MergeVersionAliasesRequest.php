<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MergeVersionAliasesRequest extends \Google\Collection
{
  protected $collection_key = 'versionAliases';
  
  public $versionAliases;

  
  public function setVersionAliases($versionAliases)
  {
    $this->versionAliases = $versionAliases;
  }
  
  public function getVersionAliases()
  {
    return $this->versionAliases;
  }
}


class_alias(GoogleCloudAiplatformV1MergeVersionAliasesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MergeVersionAliasesRequest');
