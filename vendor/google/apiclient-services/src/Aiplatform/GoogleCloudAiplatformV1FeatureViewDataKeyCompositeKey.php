<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewDataKeyCompositeKey extends \Google\Collection
{
  protected $collection_key = 'parts';
  
  public $parts;

  
  public function setParts($parts)
  {
    $this->parts = $parts;
  }
  
  public function getParts()
  {
    return $this->parts;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewDataKeyCompositeKey::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewDataKeyCompositeKey');
