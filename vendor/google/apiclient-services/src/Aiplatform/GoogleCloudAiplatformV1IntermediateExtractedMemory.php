<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1IntermediateExtractedMemory extends \Google\Model
{
  
  public $fact;

  
  public function setFact($fact)
  {
    $this->fact = $fact;
  }
  
  public function getFact()
  {
    return $this->fact;
  }
}


class_alias(GoogleCloudAiplatformV1IntermediateExtractedMemory::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1IntermediateExtractedMemory');
