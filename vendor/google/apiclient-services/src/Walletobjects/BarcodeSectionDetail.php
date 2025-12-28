<?php


namespace Google\Service\Walletobjects;

class BarcodeSectionDetail extends \Google\Model
{
  protected $fieldSelectorType = FieldSelector::class;
  protected $fieldSelectorDataType = '';

  
  public function setFieldSelector(FieldSelector $fieldSelector)
  {
    $this->fieldSelector = $fieldSelector;
  }
  
  public function getFieldSelector()
  {
    return $this->fieldSelector;
  }
}


class_alias(BarcodeSectionDetail::class, 'Google_Service_Walletobjects_BarcodeSectionDetail');
