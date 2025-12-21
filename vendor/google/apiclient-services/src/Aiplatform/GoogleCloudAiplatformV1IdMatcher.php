<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1IdMatcher extends \Google\Collection
{
  protected $collection_key = 'ids';
  
  public $ids;

  
  public function setIds($ids)
  {
    $this->ids = $ids;
  }
  
  public function getIds()
  {
    return $this->ids;
  }
}


class_alias(GoogleCloudAiplatformV1IdMatcher::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1IdMatcher');
