<?php


namespace Google\Service\ShoppingContent;

class DatafeedsCustomBatchRequestEntry extends \Google\Model
{
  
  public $batchId;
  protected $datafeedType = Datafeed::class;
  protected $datafeedDataType = '';
  
  public $datafeedId;
  
  public $merchantId;
  
  public $method;

  
  public function setBatchId($batchId)
  {
    $this->batchId = $batchId;
  }
  
  public function getBatchId()
  {
    return $this->batchId;
  }
  
  public function setDatafeed(Datafeed $datafeed)
  {
    $this->datafeed = $datafeed;
  }
  
  public function getDatafeed()
  {
    return $this->datafeed;
  }
  
  public function setDatafeedId($datafeedId)
  {
    $this->datafeedId = $datafeedId;
  }
  
  public function getDatafeedId()
  {
    return $this->datafeedId;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
}


class_alias(DatafeedsCustomBatchRequestEntry::class, 'Google_Service_ShoppingContent_DatafeedsCustomBatchRequestEntry');
