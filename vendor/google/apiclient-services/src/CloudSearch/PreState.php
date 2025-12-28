<?php


namespace Google\Service\CloudSearch;

class PreState extends \Google\Collection
{
  protected $collection_key = 'syncIds';
  
  public $labelIds;
  protected $messageKeyType = MultiKey::class;
  protected $messageKeyDataType = '';
  
  public $syncIds;
  protected $threadKeyType = MultiKey::class;
  protected $threadKeyDataType = '';

  
  public function setLabelIds($labelIds)
  {
    $this->labelIds = $labelIds;
  }
  
  public function getLabelIds()
  {
    return $this->labelIds;
  }
  
  public function setMessageKey(MultiKey $messageKey)
  {
    $this->messageKey = $messageKey;
  }
  
  public function getMessageKey()
  {
    return $this->messageKey;
  }
  
  public function setSyncIds($syncIds)
  {
    $this->syncIds = $syncIds;
  }
  
  public function getSyncIds()
  {
    return $this->syncIds;
  }
  
  public function setThreadKey(MultiKey $threadKey)
  {
    $this->threadKey = $threadKey;
  }
  
  public function getThreadKey()
  {
    return $this->threadKey;
  }
}


class_alias(PreState::class, 'Google_Service_CloudSearch_PreState');
