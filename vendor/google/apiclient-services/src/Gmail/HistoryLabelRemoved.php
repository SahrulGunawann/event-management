<?php


namespace Google\Service\Gmail;

class HistoryLabelRemoved extends \Google\Collection
{
  protected $collection_key = 'labelIds';
  
  public $labelIds;
  protected $messageType = Message::class;
  protected $messageDataType = '';

  
  public function setLabelIds($labelIds)
  {
    $this->labelIds = $labelIds;
  }
  
  public function getLabelIds()
  {
    return $this->labelIds;
  }
  
  public function setMessage(Message $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(HistoryLabelRemoved::class, 'Google_Service_Gmail_HistoryLabelRemoved');
