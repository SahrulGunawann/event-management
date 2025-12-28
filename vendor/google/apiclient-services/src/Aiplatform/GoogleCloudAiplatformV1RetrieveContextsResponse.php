<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RetrieveContextsResponse extends \Google\Model
{
  protected $contextsType = GoogleCloudAiplatformV1RagContexts::class;
  protected $contextsDataType = '';

  
  public function setContexts(GoogleCloudAiplatformV1RagContexts $contexts)
  {
    $this->contexts = $contexts;
  }
  
  public function getContexts()
  {
    return $this->contexts;
  }
}


class_alias(GoogleCloudAiplatformV1RetrieveContextsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RetrieveContextsResponse');
