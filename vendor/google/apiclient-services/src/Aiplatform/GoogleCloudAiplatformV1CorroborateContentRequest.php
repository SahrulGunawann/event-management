<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CorroborateContentRequest extends \Google\Collection
{
  protected $collection_key = 'facts';
  protected $contentType = GoogleCloudAiplatformV1Content::class;
  protected $contentDataType = '';
  protected $factsType = GoogleCloudAiplatformV1Fact::class;
  protected $factsDataType = 'array';
  protected $parametersType = GoogleCloudAiplatformV1CorroborateContentRequestParameters::class;
  protected $parametersDataType = '';

  
  public function setContent(GoogleCloudAiplatformV1Content $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setFacts($facts)
  {
    $this->facts = $facts;
  }
  
  public function getFacts()
  {
    return $this->facts;
  }
  
  public function setParameters(GoogleCloudAiplatformV1CorroborateContentRequestParameters $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(GoogleCloudAiplatformV1CorroborateContentRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CorroborateContentRequest');
