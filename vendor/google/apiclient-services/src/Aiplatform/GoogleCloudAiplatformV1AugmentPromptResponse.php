<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AugmentPromptResponse extends \Google\Collection
{
  protected $collection_key = 'facts';
  protected $augmentedPromptType = GoogleCloudAiplatformV1Content::class;
  protected $augmentedPromptDataType = 'array';
  protected $factsType = GoogleCloudAiplatformV1Fact::class;
  protected $factsDataType = 'array';

  
  public function setAugmentedPrompt($augmentedPrompt)
  {
    $this->augmentedPrompt = $augmentedPrompt;
  }
  
  public function getAugmentedPrompt()
  {
    return $this->augmentedPrompt;
  }
  
  public function setFacts($facts)
  {
    $this->facts = $facts;
  }
  
  public function getFacts()
  {
    return $this->facts;
  }
}


class_alias(GoogleCloudAiplatformV1AugmentPromptResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AugmentPromptResponse');
