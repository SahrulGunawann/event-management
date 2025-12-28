<?php


namespace Google\Service\Pubsub;

class PullRequest extends \Google\Model
{
  
  public $maxMessages;
  
  public $returnImmediately;

  
  public function setMaxMessages($maxMessages)
  {
    $this->maxMessages = $maxMessages;
  }
  
  public function getMaxMessages()
  {
    return $this->maxMessages;
  }
  
  public function setReturnImmediately($returnImmediately)
  {
    $this->returnImmediately = $returnImmediately;
  }
  
  public function getReturnImmediately()
  {
    return $this->returnImmediately;
  }
}


class_alias(PullRequest::class, 'Google_Service_Pubsub_PullRequest');
