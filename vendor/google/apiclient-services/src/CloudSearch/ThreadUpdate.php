<?php


namespace Google\Service\CloudSearch;

class ThreadUpdate extends \Google\Collection
{
  protected $collection_key = 'preState';
  protected $attributeRemovedType = AttributeRemoved::class;
  protected $attributeRemovedDataType = '';
  protected $attributeSetType = AttributeSet::class;
  protected $attributeSetDataType = '';
  protected $labelAddedType = LabelAdded::class;
  protected $labelAddedDataType = '';
  protected $labelRemovedType = LabelRemoved::class;
  protected $labelRemovedDataType = '';
  
  public $lastHistoryRecordId;
  protected $messageAddedType = MessageAdded::class;
  protected $messageAddedDataType = '';
  protected $messageDeletedType = MessageDeleted::class;
  protected $messageDeletedDataType = '';
  protected $originalThreadKeyType = MultiKey::class;
  protected $originalThreadKeyDataType = '';
  protected $preStateType = PreState::class;
  protected $preStateDataType = 'array';
  protected $threadKeyType = MultiKey::class;
  protected $threadKeyDataType = '';
  protected $threadKeySetType = ThreadKeySet::class;
  protected $threadKeySetDataType = '';
  
  public $threadLocator;
  protected $topicStateUpdateType = TopicStateUpdate::class;
  protected $topicStateUpdateDataType = '';

  
  public function setAttributeRemoved(AttributeRemoved $attributeRemoved)
  {
    $this->attributeRemoved = $attributeRemoved;
  }
  
  public function getAttributeRemoved()
  {
    return $this->attributeRemoved;
  }
  
  public function setAttributeSet(AttributeSet $attributeSet)
  {
    $this->attributeSet = $attributeSet;
  }
  
  public function getAttributeSet()
  {
    return $this->attributeSet;
  }
  
  public function setLabelAdded(LabelAdded $labelAdded)
  {
    $this->labelAdded = $labelAdded;
  }
  
  public function getLabelAdded()
  {
    return $this->labelAdded;
  }
  
  public function setLabelRemoved(LabelRemoved $labelRemoved)
  {
    $this->labelRemoved = $labelRemoved;
  }
  
  public function getLabelRemoved()
  {
    return $this->labelRemoved;
  }
  
  public function setLastHistoryRecordId($lastHistoryRecordId)
  {
    $this->lastHistoryRecordId = $lastHistoryRecordId;
  }
  
  public function getLastHistoryRecordId()
  {
    return $this->lastHistoryRecordId;
  }
  
  public function setMessageAdded(MessageAdded $messageAdded)
  {
    $this->messageAdded = $messageAdded;
  }
  
  public function getMessageAdded()
  {
    return $this->messageAdded;
  }
  
  public function setMessageDeleted(MessageDeleted $messageDeleted)
  {
    $this->messageDeleted = $messageDeleted;
  }
  
  public function getMessageDeleted()
  {
    return $this->messageDeleted;
  }
  
  public function setOriginalThreadKey(MultiKey $originalThreadKey)
  {
    $this->originalThreadKey = $originalThreadKey;
  }
  
  public function getOriginalThreadKey()
  {
    return $this->originalThreadKey;
  }
  
  public function setPreState($preState)
  {
    $this->preState = $preState;
  }
  
  public function getPreState()
  {
    return $this->preState;
  }
  
  public function setThreadKey(MultiKey $threadKey)
  {
    $this->threadKey = $threadKey;
  }
  
  public function getThreadKey()
  {
    return $this->threadKey;
  }
  
  public function setThreadKeySet(ThreadKeySet $threadKeySet)
  {
    $this->threadKeySet = $threadKeySet;
  }
  
  public function getThreadKeySet()
  {
    return $this->threadKeySet;
  }
  
  public function setThreadLocator($threadLocator)
  {
    $this->threadLocator = $threadLocator;
  }
  
  public function getThreadLocator()
  {
    return $this->threadLocator;
  }
  
  public function setTopicStateUpdate(TopicStateUpdate $topicStateUpdate)
  {
    $this->topicStateUpdate = $topicStateUpdate;
  }
  
  public function getTopicStateUpdate()
  {
    return $this->topicStateUpdate;
  }
}


class_alias(ThreadUpdate::class, 'Google_Service_CloudSearch_ThreadUpdate');
