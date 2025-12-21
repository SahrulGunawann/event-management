<?php


namespace Google\Service\Gmail;

class Message extends \Google\Collection
{
  protected $collection_key = 'labelIds';
  protected $classificationLabelValuesType = ClassificationLabelValue::class;
  protected $classificationLabelValuesDataType = 'array';
  
  public $historyId;
  
  public $id;
  
  public $internalDate;
  
  public $labelIds;
  protected $payloadType = MessagePart::class;
  protected $payloadDataType = '';
  
  public $raw;
  
  public $sizeEstimate;
  
  public $snippet;
  
  public $threadId;

  
  public function setClassificationLabelValues($classificationLabelValues)
  {
    $this->classificationLabelValues = $classificationLabelValues;
  }
  
  public function getClassificationLabelValues()
  {
    return $this->classificationLabelValues;
  }
  
  public function setHistoryId($historyId)
  {
    $this->historyId = $historyId;
  }
  
  public function getHistoryId()
  {
    return $this->historyId;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInternalDate($internalDate)
  {
    $this->internalDate = $internalDate;
  }
  
  public function getInternalDate()
  {
    return $this->internalDate;
  }
  
  public function setLabelIds($labelIds)
  {
    $this->labelIds = $labelIds;
  }
  
  public function getLabelIds()
  {
    return $this->labelIds;
  }
  
  public function setPayload(MessagePart $payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setRaw($raw)
  {
    $this->raw = $raw;
  }
  
  public function getRaw()
  {
    return $this->raw;
  }
  
  public function setSizeEstimate($sizeEstimate)
  {
    $this->sizeEstimate = $sizeEstimate;
  }
  
  public function getSizeEstimate()
  {
    return $this->sizeEstimate;
  }
  
  public function setSnippet($snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setThreadId($threadId)
  {
    $this->threadId = $threadId;
  }
  
  public function getThreadId()
  {
    return $this->threadId;
  }
}


class_alias(Message::class, 'Google_Service_Gmail_Message');
