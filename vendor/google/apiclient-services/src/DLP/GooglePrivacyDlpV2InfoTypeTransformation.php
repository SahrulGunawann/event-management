<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InfoTypeTransformation extends \Google\Collection
{
  protected $collection_key = 'infoTypes';
  protected $infoTypesType = GooglePrivacyDlpV2InfoType::class;
  protected $infoTypesDataType = 'array';
  protected $primitiveTransformationType = GooglePrivacyDlpV2PrimitiveTransformation::class;
  protected $primitiveTransformationDataType = '';

  
  public function setInfoTypes($infoTypes)
  {
    $this->infoTypes = $infoTypes;
  }
  
  public function getInfoTypes()
  {
    return $this->infoTypes;
  }
  
  public function setPrimitiveTransformation(GooglePrivacyDlpV2PrimitiveTransformation $primitiveTransformation)
  {
    $this->primitiveTransformation = $primitiveTransformation;
  }
  
  public function getPrimitiveTransformation()
  {
    return $this->primitiveTransformation;
  }
}


class_alias(GooglePrivacyDlpV2InfoTypeTransformation::class, 'Google_Service_DLP_GooglePrivacyDlpV2InfoTypeTransformation');
