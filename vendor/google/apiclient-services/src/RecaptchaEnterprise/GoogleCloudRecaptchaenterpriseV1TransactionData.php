<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1TransactionData extends \Google\Collection
{
  protected $collection_key = 'merchants';
  protected $billingAddressType = GoogleCloudRecaptchaenterpriseV1TransactionDataAddress::class;
  protected $billingAddressDataType = '';
  
  public $cardBin;
  
  public $cardLastFour;
  
  public $currencyCode;
  protected $gatewayInfoType = GoogleCloudRecaptchaenterpriseV1TransactionDataGatewayInfo::class;
  protected $gatewayInfoDataType = '';
  protected $itemsType = GoogleCloudRecaptchaenterpriseV1TransactionDataItem::class;
  protected $itemsDataType = 'array';
  protected $merchantsType = GoogleCloudRecaptchaenterpriseV1TransactionDataUser::class;
  protected $merchantsDataType = 'array';
  
  public $paymentMethod;
  protected $shippingAddressType = GoogleCloudRecaptchaenterpriseV1TransactionDataAddress::class;
  protected $shippingAddressDataType = '';
  
  public $shippingValue;
  
  public $transactionId;
  protected $userType = GoogleCloudRecaptchaenterpriseV1TransactionDataUser::class;
  protected $userDataType = '';
  
  public $value;

  
  public function setBillingAddress(GoogleCloudRecaptchaenterpriseV1TransactionDataAddress $billingAddress)
  {
    $this->billingAddress = $billingAddress;
  }
  
  public function getBillingAddress()
  {
    return $this->billingAddress;
  }
  
  public function setCardBin($cardBin)
  {
    $this->cardBin = $cardBin;
  }
  
  public function getCardBin()
  {
    return $this->cardBin;
  }
  
  public function setCardLastFour($cardLastFour)
  {
    $this->cardLastFour = $cardLastFour;
  }
  
  public function getCardLastFour()
  {
    return $this->cardLastFour;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setGatewayInfo(GoogleCloudRecaptchaenterpriseV1TransactionDataGatewayInfo $gatewayInfo)
  {
    $this->gatewayInfo = $gatewayInfo;
  }
  
  public function getGatewayInfo()
  {
    return $this->gatewayInfo;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setMerchants($merchants)
  {
    $this->merchants = $merchants;
  }
  
  public function getMerchants()
  {
    return $this->merchants;
  }
  
  public function setPaymentMethod($paymentMethod)
  {
    $this->paymentMethod = $paymentMethod;
  }
  
  public function getPaymentMethod()
  {
    return $this->paymentMethod;
  }
  
  public function setShippingAddress(GoogleCloudRecaptchaenterpriseV1TransactionDataAddress $shippingAddress)
  {
    $this->shippingAddress = $shippingAddress;
  }
  
  public function getShippingAddress()
  {
    return $this->shippingAddress;
  }
  public function setShippingValue($shippingValue)
  {
    $this->shippingValue = $shippingValue;
  }
  public function getShippingValue()
  {
    return $this->shippingValue;
  }
  
  public function setTransactionId($transactionId)
  {
    $this->transactionId = $transactionId;
  }
  
  public function getTransactionId()
  {
    return $this->transactionId;
  }
  
  public function setUser(GoogleCloudRecaptchaenterpriseV1TransactionDataUser $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
  public function setValue($value)
  {
    $this->value = $value;
  }
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1TransactionData::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1TransactionData');
