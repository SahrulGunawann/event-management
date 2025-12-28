<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1QaQuestionTuningMetadata extends \Google\Collection
{
  protected $collection_key = 'datasetValidationWarnings';
  
  public $datasetValidationWarnings;
  
  public $totalValidLabelCount;
  
  public $tuningError;

  
  public function setDatasetValidationWarnings($datasetValidationWarnings)
  {
    $this->datasetValidationWarnings = $datasetValidationWarnings;
  }
  
  public function getDatasetValidationWarnings()
  {
    return $this->datasetValidationWarnings;
  }
  
  public function setTotalValidLabelCount($totalValidLabelCount)
  {
    $this->totalValidLabelCount = $totalValidLabelCount;
  }
  
  public function getTotalValidLabelCount()
  {
    return $this->totalValidLabelCount;
  }
  
  public function setTuningError($tuningError)
  {
    $this->tuningError = $tuningError;
  }
  
  public function getTuningError()
  {
    return $this->tuningError;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1QaQuestionTuningMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1QaQuestionTuningMetadata');
