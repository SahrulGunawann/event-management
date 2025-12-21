<?php


namespace Google\Service\CloudSearch;

class LabelRemoved extends \Google\Collection
{
  protected $collection_key = 'messageKeys';
  
  public $labelId;
  
  public $labelName;
  protected $messageKeysType = MultiKey::class;
  protected $messageKeysDataType = 'array';
  
  public $syncId;

  
  public function setLabelId($labelId)
  {
    $this->labelId = $labelId;
  }
  
  public function getLabelId()
  {
    return $this->labelId;
  }
  
  public function setLabelName($labelName)
  {
    $this->labelName = $labelName;
  }
  
  public function getLabelName()
  {
    return $this->labelName;
  }
  
  public function setMessageKeys($messageKeys)
  {
    $this->messageKeys = $messageKeys;
  }
  
  public function getMessageKeys()
  {
    return $this->messageKeys;
  }
  
  public function setSyncId($syncId)
  {
    $this->syncId = $syncId;
  }
  
  public function getSyncId()
  {
    return $this->syncId;
  }
}


class_alias(LabelRemoved::class, 'Google_Service_CloudSearch_LabelRemoved');
