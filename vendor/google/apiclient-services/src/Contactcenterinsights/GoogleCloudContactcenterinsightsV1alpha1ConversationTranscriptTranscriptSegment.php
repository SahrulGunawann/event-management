<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1ConversationTranscriptTranscriptSegment extends \Google\Collection
{
  protected $collection_key = 'words';
  
  public $channelTag;
  
  public $confidence;
  protected $dialogflowSegmentMetadataType = GoogleCloudContactcenterinsightsV1alpha1ConversationTranscriptTranscriptSegmentDialogflowSegmentMetadata::class;
  protected $dialogflowSegmentMetadataDataType = '';
  
  public $languageCode;
  
  public $messageTime;
  protected $segmentParticipantType = GoogleCloudContactcenterinsightsV1alpha1ConversationParticipant::class;
  protected $segmentParticipantDataType = '';
  protected $sentimentType = GoogleCloudContactcenterinsightsV1alpha1SentimentData::class;
  protected $sentimentDataType = '';
  
  public $text;
  protected $wordsType = GoogleCloudContactcenterinsightsV1alpha1ConversationTranscriptTranscriptSegmentWordInfo::class;
  protected $wordsDataType = 'array';

  
  public function setChannelTag($channelTag)
  {
    $this->channelTag = $channelTag;
  }
  
  public function getChannelTag()
  {
    return $this->channelTag;
  }
  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setDialogflowSegmentMetadata(GoogleCloudContactcenterinsightsV1alpha1ConversationTranscriptTranscriptSegmentDialogflowSegmentMetadata $dialogflowSegmentMetadata)
  {
    $this->dialogflowSegmentMetadata = $dialogflowSegmentMetadata;
  }
  
  public function getDialogflowSegmentMetadata()
  {
    return $this->dialogflowSegmentMetadata;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setMessageTime($messageTime)
  {
    $this->messageTime = $messageTime;
  }
  
  public function getMessageTime()
  {
    return $this->messageTime;
  }
  
  public function setSegmentParticipant(GoogleCloudContactcenterinsightsV1alpha1ConversationParticipant $segmentParticipant)
  {
    $this->segmentParticipant = $segmentParticipant;
  }
  
  public function getSegmentParticipant()
  {
    return $this->segmentParticipant;
  }
  
  public function setSentiment(GoogleCloudContactcenterinsightsV1alpha1SentimentData $sentiment)
  {
    $this->sentiment = $sentiment;
  }
  
  public function getSentiment()
  {
    return $this->sentiment;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setWords($words)
  {
    $this->words = $words;
  }
  
  public function getWords()
  {
    return $this->words;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1ConversationTranscriptTranscriptSegment::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1ConversationTranscriptTranscriptSegment');
