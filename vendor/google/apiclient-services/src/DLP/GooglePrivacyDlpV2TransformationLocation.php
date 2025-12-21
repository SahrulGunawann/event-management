<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TransformationLocation extends \Google\Model
{
  
  public const CONTAINER_TYPE_TRANSFORM_UNKNOWN_CONTAINER = 'TRANSFORM_UNKNOWN_CONTAINER';
  
  public const CONTAINER_TYPE_TRANSFORM_BODY = 'TRANSFORM_BODY';
  
  public const CONTAINER_TYPE_TRANSFORM_METADATA = 'TRANSFORM_METADATA';
  
  public const CONTAINER_TYPE_TRANSFORM_TABLE = 'TRANSFORM_TABLE';
  
  public $containerType;
  
  public $findingId;
  protected $recordTransformationType = GooglePrivacyDlpV2RecordTransformation::class;
  protected $recordTransformationDataType = '';

  
  public function setContainerType($containerType)
  {
    $this->containerType = $containerType;
  }
  
  public function getContainerType()
  {
    return $this->containerType;
  }
  
  public function setFindingId($findingId)
  {
    $this->findingId = $findingId;
  }
  
  public function getFindingId()
  {
    return $this->findingId;
  }
  
  public function setRecordTransformation(GooglePrivacyDlpV2RecordTransformation $recordTransformation)
  {
    $this->recordTransformation = $recordTransformation;
  }
  
  public function getRecordTransformation()
  {
    return $this->recordTransformation;
  }
}


class_alias(GooglePrivacyDlpV2TransformationLocation::class, 'Google_Service_DLP_GooglePrivacyDlpV2TransformationLocation');
