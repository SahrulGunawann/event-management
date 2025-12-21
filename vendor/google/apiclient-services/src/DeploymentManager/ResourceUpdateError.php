<?php


namespace Google\Service\DeploymentManager;

class ResourceUpdateError extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = ResourceUpdateErrorErrors::class;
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


class_alias(ResourceUpdateError::class, 'Google_Service_DeploymentManager_ResourceUpdateError');
