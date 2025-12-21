<?php


namespace Google\Service\Container;

class ParentProductConfig extends \Google\Model
{
  
  public $labels;
  
  public $productName;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setProductName($productName)
  {
    $this->productName = $productName;
  }
  
  public function getProductName()
  {
    return $this->productName;
  }
}


class_alias(ParentProductConfig::class, 'Google_Service_Container_ParentProductConfig');
