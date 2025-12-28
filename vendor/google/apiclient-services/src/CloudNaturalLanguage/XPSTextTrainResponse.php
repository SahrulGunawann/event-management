<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTextTrainResponse extends \Google\Collection
{
  protected $collection_key = 'componentModel';
  protected $componentModelType = XPSTextComponentModel::class;
  protected $componentModelDataType = 'array';

  
  public function setComponentModel($componentModel)
  {
    $this->componentModel = $componentModel;
  }
  
  public function getComponentModel()
  {
    return $this->componentModel;
  }
}


class_alias(XPSTextTrainResponse::class, 'Google_Service_CloudNaturalLanguage_XPSTextTrainResponse');
