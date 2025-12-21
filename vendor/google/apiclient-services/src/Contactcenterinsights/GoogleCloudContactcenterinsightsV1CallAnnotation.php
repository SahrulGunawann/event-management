<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1CallAnnotation extends \Google\Model
{
  protected $annotationEndBoundaryType = GoogleCloudContactcenterinsightsV1AnnotationBoundary::class;
  protected $annotationEndBoundaryDataType = '';
  protected $annotationStartBoundaryType = GoogleCloudContactcenterinsightsV1AnnotationBoundary::class;
  protected $annotationStartBoundaryDataType = '';
  
  public $channelTag;
  protected $entityMentionDataType = GoogleCloudContactcenterinsightsV1EntityMentionData::class;
  protected $entityMentionDataDataType = '';
  protected $holdDataType = GoogleCloudContactcenterinsightsV1HoldData::class;
  protected $holdDataDataType = '';
  protected $intentMatchDataType = GoogleCloudContactcenterinsightsV1IntentMatchData::class;
  protected $intentMatchDataDataType = '';
  protected $interruptionDataType = GoogleCloudContactcenterinsightsV1InterruptionData::class;
  protected $interruptionDataDataType = '';
  protected $issueMatchDataType = GoogleCloudContactcenterinsightsV1IssueMatchData::class;
  protected $issueMatchDataDataType = '';
  protected $phraseMatchDataType = GoogleCloudContactcenterinsightsV1PhraseMatchData::class;
  protected $phraseMatchDataDataType = '';
  protected $sentimentDataType = GoogleCloudContactcenterinsightsV1SentimentData::class;
  protected $sentimentDataDataType = '';
  protected $silenceDataType = GoogleCloudContactcenterinsightsV1SilenceData::class;
  protected $silenceDataDataType = '';

  
  public function setAnnotationEndBoundary(GoogleCloudContactcenterinsightsV1AnnotationBoundary $annotationEndBoundary)
  {
    $this->annotationEndBoundary = $annotationEndBoundary;
  }
  
  public function getAnnotationEndBoundary()
  {
    return $this->annotationEndBoundary;
  }
  
  public function setAnnotationStartBoundary(GoogleCloudContactcenterinsightsV1AnnotationBoundary $annotationStartBoundary)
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
  
  public function setEntityMentionData(GoogleCloudContactcenterinsightsV1EntityMentionData $entityMentionData)
  {
    $this->entityMentionData = $entityMentionData;
  }
  
  public function getEntityMentionData()
  {
    return $this->entityMentionData;
  }
  
  public function setHoldData(GoogleCloudContactcenterinsightsV1HoldData $holdData)
  {
    $this->holdData = $holdData;
  }
  
  public function getHoldData()
  {
    return $this->holdData;
  }
  
  public function setIntentMatchData(GoogleCloudContactcenterinsightsV1IntentMatchData $intentMatchData)
  {
    $this->intentMatchData = $intentMatchData;
  }
  
  public function getIntentMatchData()
  {
    return $this->intentMatchData;
  }
  
  public function setInterruptionData(GoogleCloudContactcenterinsightsV1InterruptionData $interruptionData)
  {
    $this->interruptionData = $interruptionData;
  }
  
  public function getInterruptionData()
  {
    return $this->interruptionData;
  }
  
  public function setIssueMatchData(GoogleCloudContactcenterinsightsV1IssueMatchData $issueMatchData)
  {
    $this->issueMatchData = $issueMatchData;
  }
  
  public function getIssueMatchData()
  {
    return $this->issueMatchData;
  }
  
  public function setPhraseMatchData(GoogleCloudContactcenterinsightsV1PhraseMatchData $phraseMatchData)
  {
    $this->phraseMatchData = $phraseMatchData;
  }
  
  public function getPhraseMatchData()
  {
    return $this->phraseMatchData;
  }
  
  public function setSentimentData(GoogleCloudContactcenterinsightsV1SentimentData $sentimentData)
  {
    $this->sentimentData = $sentimentData;
  }
  
  public function getSentimentData()
  {
    return $this->sentimentData;
  }
  
  public function setSilenceData(GoogleCloudContactcenterinsightsV1SilenceData $silenceData)
  {
    $this->silenceData = $silenceData;
  }
  
  public function getSilenceData()
  {
    return $this->silenceData;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1CallAnnotation::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1CallAnnotation');
