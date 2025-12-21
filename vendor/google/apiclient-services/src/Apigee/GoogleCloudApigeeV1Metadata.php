<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Metadata extends \Google\Collection
{
  protected $collection_key = 'notices';
  
  public $errors;
  
  public $notices;

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setNotices($notices)
  {
    $this->notices = $notices;
  }
  
  public function getNotices()
  {
    return $this->notices;
  }
}


class_alias(GoogleCloudApigeeV1Metadata::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Metadata');
