<?php


namespace Google\Service\ServiceConsumerManagement;

class MethodSettings extends \Google\Collection
{
  protected $collection_key = 'autoPopulatedFields';
  
  public $autoPopulatedFields;
  protected $batchingType = BatchingConfigProto::class;
  protected $batchingDataType = '';
  protected $longRunningType = LongRunning::class;
  protected $longRunningDataType = '';
  
  public $selector;

  
  public function setAutoPopulatedFields($autoPopulatedFields)
  {
    $this->autoPopulatedFields = $autoPopulatedFields;
  }
  
  public function getAutoPopulatedFields()
  {
    return $this->autoPopulatedFields;
  }
  
  public function setBatching(BatchingConfigProto $batching)
  {
    $this->batching = $batching;
  }
  
  public function getBatching()
  {
    return $this->batching;
  }
  
  public function setLongRunning(LongRunning $longRunning)
  {
    $this->longRunning = $longRunning;
  }
  
  public function getLongRunning()
  {
    return $this->longRunning;
  }
  
  public function setSelector($selector)
  {
    $this->selector = $selector;
  }
  
  public function getSelector()
  {
    return $this->selector;
  }
}


class_alias(MethodSettings::class, 'Google_Service_ServiceConsumerManagement_MethodSettings');
