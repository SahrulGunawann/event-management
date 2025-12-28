<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainIngestConversationsRequestTranscriptObjectConfig extends \Google\Model
{
  
  public const MEDIUM_MEDIUM_UNSPECIFIED = 'MEDIUM_UNSPECIFIED';
  
  public const MEDIUM_PHONE_CALL = 'PHONE_CALL';
  
  public const MEDIUM_CHAT = 'CHAT';
  
  public $medium;

  
  public function setMedium($medium)
  {
    $this->medium = $medium;
  }
  
  public function getMedium()
  {
    return $this->medium;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainIngestConversationsRequestTranscriptObjectConfig::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainIngestConversationsRequestTranscriptObjectConfig');
