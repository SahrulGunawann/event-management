<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAssistAnswerReply extends \Google\Model
{
  protected $groundedContentType = GoogleCloudDiscoveryengineV1alphaAssistantGroundedContent::class;
  protected $groundedContentDataType = '';
  
  public $replyId;

  
  public function setGroundedContent(GoogleCloudDiscoveryengineV1alphaAssistantGroundedContent $groundedContent)
  {
    $this->groundedContent = $groundedContent;
  }
  
  public function getGroundedContent()
  {
    return $this->groundedContent;
  }
  
  public function setReplyId($replyId)
  {
    $this->replyId = $replyId;
  }
  
  public function getReplyId()
  {
    return $this->replyId;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAssistAnswerReply::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAssistAnswerReply');
