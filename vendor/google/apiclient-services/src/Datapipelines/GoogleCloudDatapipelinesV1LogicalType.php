<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1LogicalType extends \Google\Model
{
  protected $enumerationTypeType = GoogleCloudDatapipelinesV1LogicalTypeEnumerationType::class;
  protected $enumerationTypeDataType = '';
  protected $fixedBytesType = GoogleCloudDatapipelinesV1LogicalTypeFixedBytes::class;
  protected $fixedBytesDataType = '';

  
  public function setEnumerationType(GoogleCloudDatapipelinesV1LogicalTypeEnumerationType $enumerationType)
  {
    $this->enumerationType = $enumerationType;
  }
  
  public function getEnumerationType()
  {
    return $this->enumerationType;
  }
  
  public function setFixedBytes(GoogleCloudDatapipelinesV1LogicalTypeFixedBytes $fixedBytes)
  {
    $this->fixedBytes = $fixedBytes;
  }
  
  public function getFixedBytes()
  {
    return $this->fixedBytes;
  }
}


class_alias(GoogleCloudDatapipelinesV1LogicalType::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1LogicalType');
