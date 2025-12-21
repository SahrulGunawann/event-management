<?php


namespace Google\Service\CloudSearch;

class ImapUidsReassign extends \Google\Collection
{
  protected $collection_key = 'messageId';
  
  public $labelId;
  
  public $messageId;

  
  public function setLabelId($labelId)
  {
    $this->labelId = $labelId;
  }
  
  public function getLabelId()
  {
    return $this->labelId;
  }
  
  public function setMessageId($messageId)
  {
    $this->messageId = $messageId;
  }
  
  public function getMessageId()
  {
    return $this->messageId;
  }
}


class_alias(ImapUidsReassign::class, 'Google_Service_CloudSearch_ImapUidsReassign');
