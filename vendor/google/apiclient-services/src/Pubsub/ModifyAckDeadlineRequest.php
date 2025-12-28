<?php


namespace Google\Service\Pubsub;

class ModifyAckDeadlineRequest extends \Google\Collection
{
  protected $collection_key = 'ackIds';
  
  public $ackDeadlineSeconds;
  
  public $ackIds;

  
  public function setAckDeadlineSeconds($ackDeadlineSeconds)
  {
    $this->ackDeadlineSeconds = $ackDeadlineSeconds;
  }
  
  public function getAckDeadlineSeconds()
  {
    return $this->ackDeadlineSeconds;
  }
  
  public function setAckIds($ackIds)
  {
    $this->ackIds = $ackIds;
  }
  
  public function getAckIds()
  {
    return $this->ackIds;
  }
}


class_alias(ModifyAckDeadlineRequest::class, 'Google_Service_Pubsub_ModifyAckDeadlineRequest');
