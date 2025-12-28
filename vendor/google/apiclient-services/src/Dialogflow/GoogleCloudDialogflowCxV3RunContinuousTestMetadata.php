<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3RunContinuousTestMetadata extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = GoogleCloudDialogflowCxV3TestError::class;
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


class_alias(GoogleCloudDialogflowCxV3RunContinuousTestMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3RunContinuousTestMetadata');
