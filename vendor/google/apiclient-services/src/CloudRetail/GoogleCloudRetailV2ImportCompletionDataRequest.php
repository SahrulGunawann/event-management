<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ImportCompletionDataRequest extends \Google\Model
{
  protected $inputConfigType = GoogleCloudRetailV2CompletionDataInputConfig::class;
  protected $inputConfigDataType = '';
  
  public $notificationPubsubTopic;

  
  public function setInputConfig(GoogleCloudRetailV2CompletionDataInputConfig $inputConfig)
  {
    $this->inputConfig = $inputConfig;
  }
  
  public function getInputConfig()
  {
    return $this->inputConfig;
  }
  
  public function setNotificationPubsubTopic($notificationPubsubTopic)
  {
    $this->notificationPubsubTopic = $notificationPubsubTopic;
  }
  
  public function getNotificationPubsubTopic()
  {
    return $this->notificationPubsubTopic;
  }
}


class_alias(GoogleCloudRetailV2ImportCompletionDataRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ImportCompletionDataRequest');
