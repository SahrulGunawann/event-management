<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagContexts extends \Google\Collection
{
  protected $collection_key = 'contexts';
  protected $contextsType = GoogleCloudAiplatformV1RagContextsContext::class;
  protected $contextsDataType = 'array';

  
  public function setContexts($contexts)
  {
    $this->contexts = $contexts;
  }
  
  public function getContexts()
  {
    return $this->contexts;
  }
}


class_alias(GoogleCloudAiplatformV1RagContexts::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagContexts');
