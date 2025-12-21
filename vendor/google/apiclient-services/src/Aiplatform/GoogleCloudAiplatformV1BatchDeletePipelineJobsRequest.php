<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchDeletePipelineJobsRequest extends \Google\Collection
{
  protected $collection_key = 'names';
  
  public $names;

  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
}


class_alias(GoogleCloudAiplatformV1BatchDeletePipelineJobsRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchDeletePipelineJobsRequest');
