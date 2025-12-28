<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ChangeOfferRequest extends \Google\Collection
{
  protected $collection_key = 'parameters';
  
  public $billingAccount;
  
  public $offer;
  protected $parametersType = GoogleCloudChannelV1Parameter::class;
  protected $parametersDataType = 'array';
  
  public $priceReferenceId;
  
  public $purchaseOrderId;
  
  public $requestId;

  
  public function setBillingAccount($billingAccount)
  {
    $this->billingAccount = $billingAccount;
  }
  
  public function getBillingAccount()
  {
    return $this->billingAccount;
  }
  
  public function setOffer($offer)
  {
    $this->offer = $offer;
  }
  
  public function getOffer()
  {
    return $this->offer;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setPriceReferenceId($priceReferenceId)
  {
    $this->priceReferenceId = $priceReferenceId;
  }
  
  public function getPriceReferenceId()
  {
    return $this->priceReferenceId;
  }
  
  public function setPurchaseOrderId($purchaseOrderId)
  {
    $this->purchaseOrderId = $purchaseOrderId;
  }
  
  public function getPurchaseOrderId()
  {
    return $this->purchaseOrderId;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(GoogleCloudChannelV1ChangeOfferRequest::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ChangeOfferRequest');
