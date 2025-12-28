<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ErrorsErrorLocation extends \Google\Collection
{
  protected $collection_key = 'fieldPathElements';
  protected $fieldPathElementsType = GoogleAdsSearchads360V0ErrorsErrorLocationFieldPathElement::class;
  protected $fieldPathElementsDataType = 'array';

  
  public function setFieldPathElements($fieldPathElements)
  {
    $this->fieldPathElements = $fieldPathElements;
  }
  
  public function getFieldPathElements()
  {
    return $this->fieldPathElements;
  }
}


class_alias(GoogleAdsSearchads360V0ErrorsErrorLocation::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ErrorsErrorLocation');
