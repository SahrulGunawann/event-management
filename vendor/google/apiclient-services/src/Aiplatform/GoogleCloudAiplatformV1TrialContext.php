<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrialContext extends \Google\Collection
{
  protected $collection_key = 'parameters';
  
  public $description;
  protected $parametersType = GoogleCloudAiplatformV1TrialParameter::class;
  protected $parametersDataType = 'array';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(GoogleCloudAiplatformV1TrialContext::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrialContext');
