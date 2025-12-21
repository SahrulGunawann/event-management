<?php


namespace Google\Service\Eventarc;

class GoogleCloudEventarcV1PipelineMediation extends \Google\Model
{
  protected $transformationType = GoogleCloudEventarcV1PipelineMediationTransformation::class;
  protected $transformationDataType = '';

  
  public function setTransformation(GoogleCloudEventarcV1PipelineMediationTransformation $transformation)
  {
    $this->transformation = $transformation;
  }
  
  public function getTransformation()
  {
    return $this->transformation;
  }
}


class_alias(GoogleCloudEventarcV1PipelineMediation::class, 'Google_Service_Eventarc_GoogleCloudEventarcV1PipelineMediation');
