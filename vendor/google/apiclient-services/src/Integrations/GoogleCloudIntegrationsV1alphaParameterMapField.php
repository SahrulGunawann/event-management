<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaParameterMapField extends \Google\Model
{
  protected $literalValueType = GoogleCloudIntegrationsV1alphaValueType::class;
  protected $literalValueDataType = '';
  
  public $referenceKey;

  
  public function setLiteralValue(GoogleCloudIntegrationsV1alphaValueType $literalValue)
  {
    $this->literalValue = $literalValue;
  }
  
  public function getLiteralValue()
  {
    return $this->literalValue;
  }
  
  public function setReferenceKey($referenceKey)
  {
    $this->referenceKey = $referenceKey;
  }
  
  public function getReferenceKey()
  {
    return $this->referenceKey;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaParameterMapField::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaParameterMapField');
