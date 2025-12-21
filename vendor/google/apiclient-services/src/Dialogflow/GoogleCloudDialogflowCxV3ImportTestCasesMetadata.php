<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ImportTestCasesMetadata extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = GoogleCloudDialogflowCxV3TestCaseError::class;
  protected $errorsDataType = 'array';

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
}


class_alias(GoogleCloudDialogflowCxV3ImportTestCasesMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ImportTestCasesMetadata');
