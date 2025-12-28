<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistAnswerReply extends \Google\Model
{
  protected $groundedContentType = GoogleCloudDiscoveryengineV1AssistantGroundedContent::class;
  protected $groundedContentDataType = '';

  
  public function setGroundedContent(GoogleCloudDiscoveryengineV1AssistantGroundedContent $groundedContent)
  {
    $this->groundedContent = $groundedContent;
  }
  
  public function getGroundedContent()
  {
    return $this->groundedContent;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AssistAnswerReply::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistAnswerReply');
