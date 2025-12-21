<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2PublishToPubSub extends \Google\Model
{
  
  public $topic;

  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
}


class_alias(GooglePrivacyDlpV2PublishToPubSub::class, 'Google_Service_DLP_GooglePrivacyDlpV2PublishToPubSub');
