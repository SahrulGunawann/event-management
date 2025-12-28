<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AddContextChildrenRequest extends \Google\Collection
{
  protected $collection_key = 'childContexts';
  
  public $childContexts;

  
  public function setChildContexts($childContexts)
  {
    $this->childContexts = $childContexts;
  }
  
  public function getChildContexts()
  {
    return $this->childContexts;
  }
}


class_alias(GoogleCloudAiplatformV1AddContextChildrenRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AddContextChildrenRequest');
