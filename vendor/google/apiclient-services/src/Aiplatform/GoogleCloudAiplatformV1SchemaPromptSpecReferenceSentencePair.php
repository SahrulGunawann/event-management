<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptSpecReferenceSentencePair extends \Google\Model
{
  
  public $sourceSentence;
  
  public $targetSentence;

  
  public function setSourceSentence($sourceSentence)
  {
    $this->sourceSentence = $sourceSentence;
  }
  
  public function getSourceSentence()
  {
    return $this->sourceSentence;
  }
  
  public function setTargetSentence($targetSentence)
  {
    $this->targetSentence = $targetSentence;
  }
  
  public function getTargetSentence()
  {
    return $this->targetSentence;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptSpecReferenceSentencePair::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptSpecReferenceSentencePair');
