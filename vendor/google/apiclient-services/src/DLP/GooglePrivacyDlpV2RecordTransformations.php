<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2RecordTransformations extends \Google\Collection
{
  protected $collection_key = 'recordSuppressions';
  protected $fieldTransformationsType = GooglePrivacyDlpV2FieldTransformation::class;
  protected $fieldTransformationsDataType = 'array';
  protected $recordSuppressionsType = GooglePrivacyDlpV2RecordSuppression::class;
  protected $recordSuppressionsDataType = 'array';

  
  public function setFieldTransformations($fieldTransformations)
  {
    $this->fieldTransformations = $fieldTransformations;
  }
  
  public function getFieldTransformations()
  {
    return $this->fieldTransformations;
  }
  
  public function setRecordSuppressions($recordSuppressions)
  {
    $this->recordSuppressions = $recordSuppressions;
  }
  
  public function getRecordSuppressions()
  {
    return $this->recordSuppressions;
  }
}


class_alias(GooglePrivacyDlpV2RecordTransformations::class, 'Google_Service_DLP_GooglePrivacyDlpV2RecordTransformations');
