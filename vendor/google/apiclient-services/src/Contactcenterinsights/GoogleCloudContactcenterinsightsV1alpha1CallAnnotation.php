<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1CallAnnotation extends \Google\Model
{
  protected $annotationEndBoundaryType = GoogleCloudContactcenterinsightsV1alpha1AnnotationBoundary::class;
  protected $annotationEndBoundaryDataType = '';
  protected $annotationStartBoundaryType = GoogleCloudContactcenterinsightsV1alpha1AnnotationBoundary::class;
  protected $annotationStartBoundaryDataType = '';
  
  public $channelTag;
  protected $entityMentionDataType = GoogleCloudContactcenterinsightsV1alpha1EntityMentionData::class;
  protected $entityMentionDataDataType = '';
  protected $holdDataType = GoogleCloudContactcenterinsightsV1alpha1HoldData::class;
  protected $holdDataDataType = '';
  protected $intentMatchDataType = GoogleCloudContactcenterinsightsV1alpha1IntentMatchData::class;
  protected $intentMatchDataDataType = '';
  protected $interruptionDataType = GoogleCloudContactcenterinsightsV1alpha1InterruptionData::class;
  protected $interruptionDataDataType = '';
  protected $issueMatchDataType = GoogleCloudContactcenterinsightsV1alpha1IssueMatchData::class;
  protected $issueMatchDataDataType = '';
  protected $phraseMatchDataType = GoogleCloudContactcenterinsightsV1alpha1PhraseMatchData::class;
  protected $phraseMatchDataDataType = '';
  protected $sentimentDataType = GoogleCloudContactcenterinsightsV1alpha1SentimentData::class;
  protected $sentimentDataDataType = '';
  protected $silenceDataType = GoogleCloudContactcenterinsightsV1alpha1SilenceData::class;
  protected $silenceDataDataType = '';

  
  public function setAnnotationEndBoundary(GoogleCloudContactcenterinsightsV1alpha1AnnotationBoundary $annotationEndBoundary)
  {
    $this->annotationEndBoundary = $annotationEndBoundary;
  }
  
  public function getAnnotationEndBoundary()
  {
    return $this->annotationEndBoundary;
  }
  
  public function setAnnotationStartBoundary(GoogleCloudContactcenterinsightsV1alpha1AnnotationBoundary $annotationStartBoundary)
  {
    $this->annotationStartBoundary = $annotationStartBoundary;
  }
  
  public function getAnnotationStartBoundary()
  {
    return $this->annotationStartBoundary;
  }
  
  public function setChannelTag($channelTag)
  {
    $this->channelTag = $channelTag;
  }
  
  public function getChannelTag()
  {
    return $this->channelTag;
  }
  
  public function setEntityMentionData(GoogleCloudContactcenterinsightsV1alpha1EntityMentionData $entityMentionData)
  {
    $this->entityMentionData = $entityMentionData;
  }
  
  public function getEntityMentionData()
  {
    return $this->entityMentionData;
  }
  
  public function setHoldData(GoogleCloudContactcenterinsightsV1alpha1HoldData $holdData)
  {
    $this->holdData = $holdData;
  }
  
  public function getHoldData()
  {
    return $this->holdData;
  }
  
  public function setIntentMatchData(GoogleCloudContactcenterinsightsV1alpha1IntentMatchData $intentMatchData)
  {
    $this->intentMatchData = $intentMatchData;
  }
  
  public function getIntentMatchData()
  {
    return $this->intentMatchData;
  }
  
  public function setInterruptionData(GoogleCloudContactcenterinsightsV1alpha1InterruptionData $interruptionData)
  {
    $this->interruptionData = $interruptionData;
  }
  
  public function getInterruptionData()
  {
    return $this->interruptionData;
  }
  
  public function setIssueMatchData(GoogleCloudContactcenterinsightsV1alpha1IssueMatchData $issueMatchData)
  {
    $this->issueMatchData = $issueMatchData;
  }
  
  public function getIssueMatchData()
  {
    return $this->issueMatchData;
  }
  
  public function setPhraseMatchData(GoogleCloudContactcenterinsightsV1alpha1PhraseMatchData $phraseMatchData)
  {
    $this->phraseMatchData = $phraseMatchData;
  }
  
  public function getPhraseMatchData()
  {
    return $this->phraseMatchData;
  }
  
  public function setSentimentData(GoogleCloudContactcenterinsightsV1alpha1SentimentData $sentimentData)
  {
    $this->sentimentData = $sentimentData;
  }
  
  public function getSentimentData()
  {
    return $this->sentimentData;
  }
  
  public function setSilenceData(GoogleCloudContactcenterinsightsV1alpha1SilenceData $silenceData)
  {
    $this->silenceData = $silenceData;
  }
  
  public function getSilenceData()
  {
    return $this->silenceData;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1CallAnnotation::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1CallAnnotation');
