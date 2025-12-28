<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1RevisionStatus extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = GoogleCloudApigeeV1UpdateError::class;
  protected $errorsDataType = 'array';
  
  public $jsonSpec;
  
  public $replicas;
  
  public $revisionId;

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setJsonSpec($jsonSpec)
  {
    $this->jsonSpec = $jsonSpec;
  }
  
  public function getJsonSpec()
  {
    return $this->jsonSpec;
  }
  
  public function setReplicas($replicas)
  {
    $this->replicas = $replicas;
  }
  
  public function getReplicas()
  {
    return $this->replicas;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
}


class_alias(GoogleCloudApigeeV1RevisionStatus::class, 'Google_Service_Apigee_GoogleCloudApigeeV1RevisionStatus');
