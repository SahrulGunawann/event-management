<?php


namespace Google\Service\Pubsub;

class AcknowledgeRequest extends \Google\Collection
{
  protected $collection_key = 'ackIds';
  
  public $ackIds;

  
  public function setAckIds($ackIds)
  {
    $this->ackIds = $ackIds;
  }
  
  public function getAckIds()
  {
    return $this->ackIds;
  }
}


class_alias(AcknowledgeRequest::class, 'Google_Service_Pubsub_AcknowledgeRequest');
