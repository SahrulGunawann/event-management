<?php


namespace Google\Service\ShoppingContent;

class OrdersCreateTestOrderRequest extends \Google\Model
{
  
  public $country;
  
  public $templateName;
  protected $testOrderType = TestOrder::class;
  protected $testOrderDataType = '';

  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setTemplateName($templateName)
  {
    $this->templateName = $templateName;
  }
  
  public function getTemplateName()
  {
    return $this->templateName;
  }
  
  public function setTestOrder(TestOrder $testOrder)
  {
    $this->testOrder = $testOrder;
  }
  
  public function getTestOrder()
  {
    return $this->testOrder;
  }
}


class_alias(OrdersCreateTestOrderRequest::class, 'Google_Service_ShoppingContent_OrdersCreateTestOrderRequest');
