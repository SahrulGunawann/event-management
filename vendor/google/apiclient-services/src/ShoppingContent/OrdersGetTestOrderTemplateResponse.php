<?php


namespace Google\Service\ShoppingContent;

class OrdersGetTestOrderTemplateResponse extends \Google\Model
{
  
  public $kind;
  protected $templateType = TestOrder::class;
  protected $templateDataType = '';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setTemplate(TestOrder $template)
  {
    $this->template = $template;
  }
  
  public function getTemplate()
  {
    return $this->template;
  }
}


class_alias(OrdersGetTestOrderTemplateResponse::class, 'Google_Service_ShoppingContent_OrdersGetTestOrderTemplateResponse');
