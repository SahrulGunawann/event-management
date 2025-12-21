<?php


namespace Google\Service\AndroidEnterprise;

class StoreCluster extends \Google\Collection
{
  protected $collection_key = 'productId';
  
  public $id;
  protected $nameType = LocalizedText::class;
  protected $nameDataType = 'array';
  
  public $orderInPage;
  
  public $productId;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrderInPage($orderInPage)
  {
    $this->orderInPage = $orderInPage;
  }
  
  public function getOrderInPage()
  {
    return $this->orderInPage;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
}


class_alias(StoreCluster::class, 'Google_Service_AndroidEnterprise_StoreCluster');
