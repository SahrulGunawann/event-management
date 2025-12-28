<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1IndexDatapointCrowdingTag extends \Google\Model
{
  
  public $crowdingAttribute;

  
  public function setCrowdingAttribute($crowdingAttribute)
  {
    $this->crowdingAttribute = $crowdingAttribute;
  }
  
  public function getCrowdingAttribute()
  {
    return $this->crowdingAttribute;
  }
}


class_alias(GoogleCloudAiplatformV1IndexDatapointCrowdingTag::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1IndexDatapointCrowdingTag');
