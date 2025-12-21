<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1AttributeValues extends \Google\Model
{
  
  public $attribute;
  protected $enumValuesType = GoogleCloudApihubV1EnumAttributeValues::class;
  protected $enumValuesDataType = '';
  protected $jsonValuesType = GoogleCloudApihubV1StringAttributeValues::class;
  protected $jsonValuesDataType = '';
  protected $stringValuesType = GoogleCloudApihubV1StringAttributeValues::class;
  protected $stringValuesDataType = '';
  protected $uriValuesType = GoogleCloudApihubV1StringAttributeValues::class;
  protected $uriValuesDataType = '';

  
  public function setAttribute($attribute)
  {
    $this->attribute = $attribute;
  }
  
  public function getAttribute()
  {
    return $this->attribute;
  }
  
  public function setEnumValues(GoogleCloudApihubV1EnumAttributeValues $enumValues)
  {
    $this->enumValues = $enumValues;
  }
  
  public function getEnumValues()
  {
    return $this->enumValues;
  }
  
  public function setJsonValues(GoogleCloudApihubV1StringAttributeValues $jsonValues)
  {
    $this->jsonValues = $jsonValues;
  }
  
  public function getJsonValues()
  {
    return $this->jsonValues;
  }
  
  public function setStringValues(GoogleCloudApihubV1StringAttributeValues $stringValues)
  {
    $this->stringValues = $stringValues;
  }
  
  public function getStringValues()
  {
    return $this->stringValues;
  }
  
  public function setUriValues(GoogleCloudApihubV1StringAttributeValues $uriValues)
  {
    $this->uriValues = $uriValues;
  }
  
  public function getUriValues()
  {
    return $this->uriValues;
  }
}


class_alias(GoogleCloudApihubV1AttributeValues::class, 'Google_Service_APIhub_GoogleCloudApihubV1AttributeValues');
