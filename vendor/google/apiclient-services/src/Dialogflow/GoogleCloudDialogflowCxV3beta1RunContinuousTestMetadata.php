<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1RunContinuousTestMetadata extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = GoogleCloudDialogflowCxV3beta1TestError::class;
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


class_alias(GoogleCloudDialogflowCxV3beta1RunContinuousTestMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1RunContinuousTestMetadata');
