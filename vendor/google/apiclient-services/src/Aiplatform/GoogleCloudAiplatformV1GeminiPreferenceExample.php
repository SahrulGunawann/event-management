<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GeminiPreferenceExample extends \Google\Collection
{
  protected $collection_key = 'contents';
  protected $completionsType = GoogleCloudAiplatformV1GeminiPreferenceExampleCompletion::class;
  protected $completionsDataType = 'array';
  protected $contentsType = GoogleCloudAiplatformV1Content::class;
  protected $contentsDataType = 'array';

  
  public function setCompletions($completions)
  {
    $this->completions = $completions;
  }
  
  public function getCompletions()
  {
    return $this->completions;
  }
  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
}


class_alias(GoogleCloudAiplatformV1GeminiPreferenceExample::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GeminiPreferenceExample');
