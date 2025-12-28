<?php


namespace Google\Service\Eventarc;

class GoogleCloudEventarcV1PipelineMediationTransformation extends \Google\Model
{
  
  public $transformationTemplate;

  
  public function setTransformationTemplate($transformationTemplate)
  {
    $this->transformationTemplate = $transformationTemplate;
  }
  
  public function getTransformationTemplate()
  {
    return $this->transformationTemplate;
  }
}


class_alias(GoogleCloudEventarcV1PipelineMediationTransformation::class, 'Google_Service_Eventarc_GoogleCloudEventarcV1PipelineMediationTransformation');
