<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchImportModelEvaluationSlicesResponse extends \Google\Collection
{
  protected $collection_key = 'importedModelEvaluationSlices';
  
  public $importedModelEvaluationSlices;

  
  public function setImportedModelEvaluationSlices($importedModelEvaluationSlices)
  {
    $this->importedModelEvaluationSlices = $importedModelEvaluationSlices;
  }
  
  public function getImportedModelEvaluationSlices()
  {
    return $this->importedModelEvaluationSlices;
  }
}


class_alias(GoogleCloudAiplatformV1BatchImportModelEvaluationSlicesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchImportModelEvaluationSlicesResponse');
