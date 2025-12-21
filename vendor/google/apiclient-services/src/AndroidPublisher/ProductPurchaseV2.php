<?php


namespace Google\Service\AndroidPublisher;

class ProductPurchaseV2 extends \Google\Collection
{
  
  public const ACKNOWLEDGEMENT_STATE_ACKNOWLEDGEMENT_STATE_UNSPECIFIED = 'ACKNOWLEDGEMENT_STATE_UNSPECIFIED';
  
  public const ACKNOWLEDGEMENT_STATE_ACKNOWLEDGEMENT_STATE_PENDING = 'ACKNOWLEDGEMENT_STATE_PENDING';
  
  public const ACKNOWLEDGEMENT_STATE_ACKNOWLEDGEMENT_STATE_ACKNOWLEDGED = 'ACKNOWLEDGEMENT_STATE_ACKNOWLEDGED';
  protected $collection_key = 'productLineItem';
  
  public $acknowledgementState;
  
  public $kind;
  
  public $obfuscatedExternalAccountId;
  
  public $obfuscatedExternalProfileId;
  
  public $orderId;
  protected $productLineItemType = ProductLineItem::class;
  protected $productLineItemDataType = 'array';
  
  public $purchaseCompletionTime;
  protected $purchaseStateContextType = PurchaseStateContext::class;
  protected $purchaseStateContextDataType = '';
  
  public $regionCode;
  protected $testPurchaseContextType = TestPurchaseContext::class;
  protected $testPurchaseContextDataType = '';

  
  public function setAcknowledgementState($acknowledgementState)
  {
    $this->acknowledgementState = $acknowledgementState;
  }
  
  public function getAcknowledgementState()
  {
    return $this->acknowledgementState;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setObfuscatedExternalAccountId($obfuscatedExternalAccountId)
  {
    $this->obfuscatedExternalAccountId = $obfuscatedExternalAccountId;
  }
  
  public function getObfuscatedExternalAccountId()
  {
    return $this->obfuscatedExternalAccountId;
  }
  
  public function setObfuscatedExternalProfileId($obfuscatedExternalProfileId)
  {
    $this->obfuscatedExternalProfileId = $obfuscatedExternalProfileId;
  }
  
  public function getObfuscatedExternalProfileId()
  {
    return $this->obfuscatedExternalProfileId;
  }
  
  public function setOrderId($orderId)
  {
    $this->orderId = $orderId;
  }
  
  public function getOrderId()
  {
    return $this->orderId;
  }
  
  public function setProductLineItem($productLineItem)
  {
    $this->productLineItem = $productLineItem;
  }
  
  public function getProductLineItem()
  {
    return $this->productLineItem;
  }
  
  public function setPurchaseCompletionTime($purchaseCompletionTime)
  {
    $this->purchaseCompletionTime = $purchaseCompletionTime;
  }
  
  public function getPurchaseCompletionTime()
  {
    return $this->purchaseCompletionTime;
  }
  
  public function setPurchaseStateContext(PurchaseStateContext $purchaseStateContext)
  {
    $this->purchaseStateContext = $purchaseStateContext;
  }
  
  public function getPurchaseStateContext()
  {
    return $this->purchaseStateContext;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setTestPurchaseContext(TestPurchaseContext $testPurchaseContext)
  {
    $this->testPurchaseContext = $testPurchaseContext;
  }
  
  public function getTestPurchaseContext()
  {
    return $this->testPurchaseContext;
  }
}


class_alias(ProductPurchaseV2::class, 'Google_Service_AndroidPublisher_ProductPurchaseV2');
