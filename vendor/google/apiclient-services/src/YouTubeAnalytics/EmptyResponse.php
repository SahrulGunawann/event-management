<?php


namespace Google\Service\YouTubeAnalytics;

class EmptyResponse extends \Google\Model
{
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';

  
  public function setErrors(Errors $errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
}


class_alias(EmptyResponse::class, 'Google_Service_YouTubeAnalytics_EmptyResponse');
