<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainIngestConversationsRequest extends \Google\Model
{
  protected $conversationConfigType = GoogleCloudContactcenterinsightsV1mainIngestConversationsRequestConversationConfig::class;
  protected $conversationConfigDataType = '';
  protected $gcsSourceType = GoogleCloudContactcenterinsightsV1mainIngestConversationsRequestGcsSource::class;
  protected $gcsSourceDataType = '';
  
  public $parent;
  protected $redactionConfigType = GoogleCloudContactcenterinsightsV1mainRedactionConfig::class;
  protected $redactionConfigDataType = '';
  
  public $sampleSize;
  protected $speechConfigType = GoogleCloudContactcenterinsightsV1mainSpeechConfig::class;
  protected $speechConfigDataType = '';
  protected $transcriptObjectConfigType = GoogleCloudContactcenterinsightsV1mainIngestConversationsRequestTranscriptObjectConfig::class;
  protected $transcriptObjectConfigDataType = '';

  
  public function setConversationConfig(GoogleCloudContactcenterinsightsV1mainIngestConversationsRequestConversationConfig $conversationConfig)
  {
    $this->conversationConfig = $conversationConfig;
  }
  
  public function getConversationConfig()
  {
    return $this->conversationConfig;
  }
  
  public function setGcsSource(GoogleCloudContactcenterinsightsV1mainIngestConversationsRequestGcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setRedactionConfig(GoogleCloudContactcenterinsightsV1mainRedactionConfig $redactionConfig)
  {
    $this->redactionConfig = $redactionConfig;
  }
  
  public function getRedactionConfig()
  {
    return $this->redactionConfig;
  }
  
  public function setSampleSize($sampleSize)
  {
    $this->sampleSize = $sampleSize;
  }
  
  public function getSampleSize()
  {
    return $this->sampleSize;
  }
  
  public function setSpeechConfig(GoogleCloudContactcenterinsightsV1mainSpeechConfig $speechConfig)
  {
    $this->speechConfig = $speechConfig;
  }
  
  public function getSpeechConfig()
  {
    return $this->speechConfig;
  }
  
  public function setTranscriptObjectConfig(GoogleCloudContactcenterinsightsV1mainIngestConversationsRequestTranscriptObjectConfig $transcriptObjectConfig)
  {
    $this->transcriptObjectConfig = $transcriptObjectConfig;
  }
  
  public function getTranscriptObjectConfig()
  {
    return $this->transcriptObjectConfig;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainIngestConversationsRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainIngestConversationsRequest');
