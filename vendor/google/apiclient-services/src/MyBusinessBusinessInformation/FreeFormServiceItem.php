<?php


namespace Google\Service\MyBusinessBusinessInformation;

class FreeFormServiceItem extends \Google\Model
{
  
  public $category;
  protected $labelType = Label::class;
  protected $labelDataType = '';

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setLabel(Label $label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
}


class_alias(FreeFormServiceItem::class, 'Google_Service_MyBusinessBusinessInformation_FreeFormServiceItem');
