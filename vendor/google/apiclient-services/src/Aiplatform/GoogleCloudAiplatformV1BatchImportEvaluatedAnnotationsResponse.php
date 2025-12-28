<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchImportEvaluatedAnnotationsResponse extends \Google\Model
{
  
  public $importedEvaluatedAnnotationsCount;

  
  public function setImportedEvaluatedAnnotationsCount($importedEvaluatedAnnotationsCount)
  {
    $this->importedEvaluatedAnnotationsCount = $importedEvaluatedAnnotationsCount;
  }
  
  public function getImportedEvaluatedAnnotationsCount()
  {
    return $this->importedEvaluatedAnnotationsCount;
  }
}


class_alias(GoogleCloudAiplatformV1BatchImportEvaluatedAnnotationsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchImportEvaluatedAnnotationsResponse');
