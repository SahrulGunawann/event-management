<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainCallAnnotation extends \Google\Model
{
  protected $annotationEndBoundaryType = GoogleCloudContactcenterinsightsV1mainAnnotationBoundary::class;
  protected $annotationEndBoundaryDataType = '';
  protected $annotationStartBoundaryType = GoogleCloudContactcenterinsightsV1mainAnnotationBoundary::class;
  protected $annotationStartBoundaryDataType = '';
  
  public $channelTag;
  protected $entityMentionDataType = GoogleCloudContactcenterinsightsV1mainEntityMentionData::class;
  protected $entityMentionDataDataType = '';
  protected $holdDataType = GoogleCloudContactcenterinsightsV1mainHoldData::class;
  protected $holdDataDataType = '';
  protected $intentMatchDataType = GoogleCloudContactcenterinsightsV1mainIntentMatchData::class;
  protected $intentMatchDataDataType = '';
  protected $interruptionDataType = GoogleCloudContactcenterinsightsV1mainInterruptionData::class;
  protected $interruptionDataDataType = '';
  protected $issueMatchDataType = GoogleCloudContactcenterinsightsV1mainIssueMatchData::class;
  protected $issueMatchDataDataType = '';
  protected $phraseMatchDataType = GoogleCloudContactcenterinsightsV1mainPhraseMatchData::class;
  protected $phraseMatchDataDataType = '';
  protected $sentimentDataType = GoogleCloudContactcenterinsightsV1mainSentimentData::class;
  protected $sentimentDataDataType = '';
  protected $silenceDataType = GoogleCloudContactcenterinsightsV1mainSilenceData::class;
  protected $silenceDataDataType = '';

  
  public function setAnnotationEndBoundary(GoogleCloudContactcenterinsightsV1mainAnnotationBoundary $annotationEndBoundary)
  {
    $this->annotationEndBoundary = $annotationEndBoundary;
  }
  
  public function getAnnotationEndBoundary()
  {
    return $this->annotationEndBoundary;
  }
  
  public function setAnnotationStartBoundary(GoogleCloudContactcenterinsightsV1mainAnnotationBoundary $annotationStartBoundary)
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
  
  public function setEntityMentionData(GoogleCloudContactcenterinsightsV1mainEntityMentionData $entityMentionData)
  {
    $this->entityMentionData = $entityMentionData;
  }
  
  public function getEntityMentionData()
  {
    return $this->entityMentionData;
  }
  
  public function setHoldData(GoogleCloudContactcenterinsightsV1mainHoldData $holdData)
  {
    $this->holdData = $holdData;
  }
  
  public function getHoldData()
  {
    return $this->holdData;
  }
  
  public function setIntentMatchData(GoogleCloudContactcenterinsightsV1mainIntentMatchData $intentMatchData)
  {
    $this->intentMatchData = $intentMatchData;
  }
  
  public function getIntentMatchData()
  {
    return $this->intentMatchData;
  }
  
  public function setInterruptionData(GoogleCloudContactcenterinsightsV1mainInterruptionData $interruptionData)
  {
    $this->interruptionData = $interruptionData;
  }
  
  public function getInterruptionData()
  {
    return $this->interruptionData;
  }
  
  public function setIssueMatchData(GoogleCloudContactcenterinsightsV1mainIssueMatchData $issueMatchData)
  {
    $this->issueMatchData = $issueMatchData;
  }
  
  public function getIssueMatchData()
  {
    return $this->issueMatchData;
  }
  
  public function setPhraseMatchData(GoogleCloudContactcenterinsightsV1mainPhraseMatchData $phraseMatchData)
  {
    $this->phraseMatchData = $phraseMatchData;
  }
  
  public function getPhraseMatchData()
  {
    return $this->phraseMatchData;
  }
  
  public function setSentimentData(GoogleCloudContactcenterinsightsV1mainSentimentData $sentimentData)
  {
    $this->sentimentData = $sentimentData;
  }
  
  public function getSentimentData()
  {
    return $this->sentimentData;
  }
  
  public function setSilenceData(GoogleCloudContactcenterinsightsV1mainSilenceData $silenceData)
  {
    $this->silenceData = $silenceData;
  }
  
  public function getSilenceData()
  {
    return $this->silenceData;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainCallAnnotation::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainCallAnnotation');
