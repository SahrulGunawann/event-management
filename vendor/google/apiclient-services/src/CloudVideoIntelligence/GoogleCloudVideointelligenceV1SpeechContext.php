<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1SpeechContext extends \Google\Collection
{
  protected $collection_key = 'phrases';
  
  public $phrases;

  
  public function setPhrases($phrases)
  {
    $this->phrases = $phrases;
  }
  
  public function getPhrases()
  {
    return $this->phrases;
  }
}


class_alias(GoogleCloudVideointelligenceV1SpeechContext::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1SpeechContext');
